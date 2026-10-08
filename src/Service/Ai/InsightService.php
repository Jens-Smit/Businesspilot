<?php

namespace App\Service\Ai;

use App\Entity\AiInsight;
use App\Entity\EmailTemplate;
use App\Enum\MailType;
use App\Repository\AiInsightRepository;
use App\Repository\EmailTemplateRepository;
use App\Service\Stats\CampaignStats;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\AI\Agent\AgentInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Wertet die Kampagnendaten systematisch aus und lässt die KI Erkenntnisse sowie eine neue
 * Vorlagen-Variante vorschlagen. Die Erkenntnisse fließen automatisch in neue Entwürfe ein.
 * Die Vorlage wird nur auf Knopfdruck des Users übernommen.
 */
final class InsightService
{
    private const SYSTEM = <<<'TXT'
Du bist Analyst für B2B-E-Mail-Kaltakquise im deutschsprachigen Raum. Du bekommst Kennzahlen je Vorlagen-Variante sowie Beispiele erfolgreicher und ignorierter Mails.
Leite daraus datenbasierte, konkrete Erkenntnisse ab (Betreffzeilen, Länge, Einstieg, Call-to-Action, Nachfass-Strategie). Sei ehrlich bei kleinen Stichproben (unter 30 Mails ist die Aussagekraft gering) und formuliere dann Hypothesen statt Fakten.
Schlage zusätzlich EINE neue Vorlagen-Variante für Akquise-Mails vor, die die Erkenntnisse umsetzt. Die Vorlage ist ein Beispieltext mit Struktur (keine Platzhalter in Klammern), den eine KI später je Kunde individualisiert. Ohne Grußformel/Signatur.
Antworte AUSSCHLIESSLICH mit JSON:
{"summary": "2-3 Sätze Gesamtbild", "learnings": ["Erkenntnis 1", "..."], "suggested_template": {"name": "kurzer eindeutiger Name", "subject": "Betreff-Vorgabe", "body": "Beispieltext"}}
TXT;

    public function __construct(
        #[Autowire(service: 'ai.agent.analyst')]
        private readonly AgentInterface $agent,
        private readonly CampaignStats $stats,
        private readonly EmailTemplateRepository $templates,
        private readonly AiInsightRepository $insights,
        private readonly EntityManagerInterface $em,
    ) {
    }

    public function run(int $minSent = 10): ?AiInsight
    {
        $overview = $this->stats->overview();
        if ($overview['sent'] < $minSent) {
            return null;
        }

        $variants = $this->stats->variantStats();
        $existing = array_map(static fn (EmailTemplate $t): string => $t->name, $this->templates->findBy(['type' => MailType::Acquisition]));

        $payload = [
            'gesamt' => $overview,
            'varianten' => $variants,
            'beispiele' => $this->stats->examples(5),
            'vorhandene_vorlagen_namen' => $existing,
        ];
        $user = "KAMPAGNENDATEN (JSON):\n".json_encode($payload, \JSON_PRETTY_PRINT | \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_SLASHES);

        $data = JsonResponder::call($this->agent, self::SYSTEM, $user, 0.3);

        $learnings = array_filter(array_map('strval', (array) ($data['learnings'] ?? [])));
        $content = trim((string) ($data['summary'] ?? ''));
        if ($learnings) {
            $content .= "\n\n- ".implode("\n- ", $learnings);
        }
        if ('' === trim($content)) {
            throw new \RuntimeException('Die KI hat keine Auswertung geliefert.');
        }

        foreach ($this->em->getRepository(AiInsight::class)->findBy(['active' => true]) as $old) {
            $old->active = false;
        }

        $insight = new AiInsight();
        $insight->content = $content;
        $insight->statsSnapshot = ['overview' => $overview, 'variants' => $variants];

        $tpl = $data['suggested_template'] ?? null;
        if (\is_array($tpl) && !empty($tpl['name']) && !empty($tpl['subject']) && !empty($tpl['body'])) {
            $name = mb_substr((string) $tpl['name'], 0, 120);
            if (\in_array($name, $existing, true)) {
                $name .= ' ('.date('d.m.').')';
            }
            $insight->suggestedTemplate = ['name' => $name, 'subject' => (string) $tpl['subject'], 'body' => (string) $tpl['body']];
        }

        $this->em->persist($insight);
        $this->em->flush();

        return $insight;
    }

    /** Übernimmt den KI-Vorschlag als aktive Vorlage (nur auf User-Aktion) */
    public function adoptSuggestion(AiInsight $insight): ?EmailTemplate
    {
        $s = $insight->suggestedTemplate;
        if (!$s || $insight->suggestionAdopted) {
            return null;
        }

        $template = new EmailTemplate();
        $template->name = $s['name'] ?? 'KI-Vorschlag';
        $template->type = MailType::Acquisition;
        $template->subject = $s['subject'] ?? '';
        $template->body = $s['body'] ?? '';
        $template->instructions = 'Von der KI aus der Kampagnenauswertung vorgeschlagen.';
        $template->active = true;
        $insight->suggestionAdopted = true;

        $this->em->persist($template);
        $this->em->flush();

        return $template;
    }
}
