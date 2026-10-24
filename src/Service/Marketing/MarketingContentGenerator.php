<?php

namespace App\Service\Marketing;

use App\Entity\MarketingPost;
use App\Entity\MarketingTopic;
use App\Enum\MarketingChannel;
use App\Repository\SupportKnowledgeRepository;
use App\Service\Ai\JsonResponder;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\AI\Agent\AgentInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Erzeugt aus einem Themen-Vorschlag den konkreten Beitrag (LinkedIn-Post
 * oder Blogpost) inklusive Bildbeschreibung, Laedt das Bild ueber Pollinations
 * und legt den Beitrag als ENTWURF zur Vorschau/Freigabe an. Veroeffentlicht
 * wird hier nie etwas. Per refine() passt die KI einen Entwurf anhand eines
 * User-Prompts an.
 */
final class MarketingContentGenerator
{
    private const LINKEDIN = <<<'TXT'
Du schreibst LinkedIn-Posts (Deutsch) fuer den Gruender von GastroOS, einem Gastronomie-Betriebssystem ("Vision Gastro": Reservierungen, Tischverwaltung, Dienstplaene, Zeiterfassung, Lohnabrechnung, Vertraege, Schnittstellen).
Perspektive: persoenlich, aus der Praxis fuer Gastronomen (Ich-Perspektive des Betriebs, keine kuenstlichen Floskeln, kein Buzzword-Bingo).

Regeln:
- Aufbau: starker 1-2-zeiliger Hook, dann 3-5 kurze Absaetze mit konkretem Nutzen (Zahlen, Beispiel-Szenario aus dem Gastrobetrieb), eindeutige Erkenntnis als Schluss.
- Sprache: Deutsch, praezise, ohne Marketing-Blabla. Hoechstens 3 Emojis im gesamten Text. Keine Links, wenn keine URL genannt wird.
- Hashtags: genau 3-5 am Ende, in einer Zeile, passend zum Thema (z. B. #Gastro #Dienstplan).
- Maximal 2900 Zeichen Gesamtext.
- Antworte AUSSCHLIESSLICH mit einem JSON-Objekt: {"text": "...", "image_prompt": "..."} ohne Markdown-Codeblock.
- image_prompt: englische, visuelle Beschreibung fuer ein Bild (Fotorealistisch, kein Text im Bild, max. 600 Zeichen), passend zum Thema.
TXT;

    private const BLOG = <<<'TXT'
Du schreibst Blogartikel (Deutsch) fuer die Website des Gruenders von GastroOS, einem Gastronomie-Betriebssystem ("Vision Gastro": Reservierungen, Tischverwaltung, Dienstplaene, Zeiterfassung, Fehlzeiten, Lohnabrechnung, Vertraege, Rollen & Rechte, Abrechnung, Schnittstellen).
Zielgruppe: Gastronomen, Restaurant- und Hotelbetreiber, Geschaeftsfuehrer.

Regeln:
- Struktur: Einleitung mit konkretem Problem aus dem Betrieb, 3-5 Abschnitte mit Ueberschriften (<h2>), jedes Problem mit Loesung aus GastroOS, Abschluss mit Fazit und Handlungsaufruf.
- Format: NUR HTML mit <h2>, <h3>, <p>, <ul>, <li>, <strong>. Keine <script>-/<style>-Tags, keine Bilder im HTML (das Titelbild wird separat generiert), kein Markdown.
- Sprache: Deutsch, Sie-Form gegenueber dem Leser, praezise und lösungsorientiert, keine Floskeln, keine Schachtelsaetze.
- Umfang: 500-900 Woerter, SEO-freundlich (Keyword natuerlich einbauen).
- Antworte AUSSCHLIESSLICH mit einem JSON-Objekt: {"title": "...", "html": "...", "image_prompt": "..."} ohne Markdown-Codeblock.
- title: SEO-Titel (max. 80 Zeichen); html: vollstaendiger Artikel-HTML (ohne <h1>, der Titel wird separat gesetzt).
- image_prompt: englische, visuelle Beschreibung fuer das Titelbild (fotorealistisch, kein Text im Bild, max. 600 Zeichen).
TXT;

    public function __construct(
        #[Autowire(service: 'ai.agent.marketer')]
        private readonly AgentInterface $agent,
        private readonly SupportKnowledgeRepository $knowledge,
        private readonly ImageGenerator $images,
        private readonly EntityManagerInterface $em,
        #[Autowire('%app.product_name%')]
        private readonly string $productName,
        #[Autowire('%app.product_url%')]
        private readonly string $productUrl,
    ) {
    }

    public function createPost(MarketingTopic $topic, MarketingChannel $channel): MarketingPost
    {
        $data = JsonResponder::call($this->agent, $this->system($channel), $this->buildUser($topic, $channel), 0.5);

        $post = new MarketingPost();
        $post->topic = $topic;
        $post->channel = $channel;
        $post->title = $this->extractTitle($data, $topic, $channel);
        $post->content = $this->extractContent($data, $channel);
        $post->imagePrompt = '' !== trim((string) ($data['image_prompt'] ?? '')) ? trim((string) $data['image_prompt']) : $topic->title;

        try {
            $post->imageUrl = $this->images->generate($post->imagePrompt ?? '', 'marketing-topic-'.($topic->id ?? 0));
        } catch (\Throwable) {
            $post->imageUrl = null; // Beitrag ohne Bild zulassen, Bild kann in der Vorschau neu generiert werden
        }

        $topic->updatedAt = new \DateTimeImmutable();
        $this->em->persist($post);
        $this->em->flush();

        return $post;
    }

    /**
     * Passt einen Entwurf anhand eines User-Prompts an (KI-Iterierung in der Vorschau).
     */
    public function refine(MarketingPost $post, string $prompt): void
    {
        $system = $this->system($post->channel)."\n\nZUSAETZLICHE REGEL: Der Beitrag existiert bereits. Passe ihn exakt nach der ANWEISUNG DES USERS an und behalte alles Unangeforderte bei. Antworte mit dem GLEICHEN JSON-Format.";

        $user = 'VORHANDENER BEITRA'.'G (Titel): '.$post->title."\n"
            .'VORHANDENER BEITRAG (Inhalt):'."\n".$post->content."\n\n"
            .'ANWEISUNG DES USERS: '.trim($prompt)."\n\n"
            .'AUFGABE: Angepassten Beitrag als JSON liefern.';

        $data = JsonResponder::call($this->agent, $system, $user, 0.4);

        $title = $this->extractTitle($data, $post->topic, $post->channel);
        if ('' !== trim($title)) {
            $post->title = $title;
        }
        $content = $this->extractContent($data, $post->channel);
        if ('' !== trim($content)) {
            $post->content = $content;
        }
        $imagePrompt = trim((string) ($data['image_prompt'] ?? ''));
        if ('' !== $imagePrompt) {
            $post->imagePrompt = $imagePrompt;
        }

        $post->updatedAt = new \DateTimeImmutable();
        $this->em->flush();
    }

    private function system(MarketingChannel $channel): string
    {
        return MarketingChannel::Linkedin === $channel ? self::LINKEDIN : self::BLOG;
    }

    private function buildUser(MarketingTopic $topic, MarketingChannel $channel): string
    {
        $user = 'PRODUKT: '.$this->productName;
        if ('' !== trim($this->productUrl)) {
            $user .= ' ('.trim($this->productUrl).')';
        }
        $user .= "\n\nTHEMA: ".$topic->title."\n"
            .'BESCHREIBUNG: '.$topic->description."\n"
            .'ZIELGRUPPE: '.($topic->audience ?? 'Gastronomen und Betriebsleiter')."\n"
            .'KEYWORDS: '.($topic->keywords ?? '')."\n\n"
            .'ANGEHEFTETES WISSEN:'."\n".$this->pinnedKnowledge()."\n"
            .'(Weitere Details kannst du mit dem Tool support_knowledge nachschlagen.)'."\n\n"
            .'AUFGABE: Schreibe '.(MarketingChannel::Linkedin === $channel ? 'den LinkedIn-Post' : 'den Blogartikel').' als JSON.';

        return $user;
    }

    /** @param array<string, mixed> $data */
    private function extractTitle(array $data, ?MarketingTopic $topic, MarketingChannel $channel): string
    {
        $title = trim((string) ($data['title'] ?? ''));
        if ('' !== $title) {
            return mb_substr($title, 0, 255);
        }
        if (MarketingChannel::Linkedin === $channel) {
            return mb_substr('LinkedIn: '.($topic->title ?? 'Beitrag'), 0, 255);
        }

        return mb_substr($topic->title ?? 'Beitrag', 0, 255);
    }

    /** @param array<string, mixed> $data */
    private function extractContent(array $data, MarketingChannel $channel): string
    {
        $key = MarketingChannel::Linkedin === $channel ? 'text' : 'html';
        $content = trim((string) ($data[$key] ?? ''));
        if ('' === $content) {
            throw new \RuntimeException('Die KI hat keinen Beitragstext geliefert.');
        }

        return $content;
    }

    private function pinnedKnowledge(): string
    {
        $out = '';
        foreach ($this->knowledge->findPinned() as $entry) {
            $out .= '### '.$entry->title."\n".mb_substr($entry->content, 0, 600)."\n\n";
        }

        return '' === $out ? '(keine angehefteten Eintraege – nutze das Tool support_knowledge)' : mb_substr($out, 0, 8000);
    }
}
