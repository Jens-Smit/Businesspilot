<?php

namespace App\Command;

use App\Entity\EmailTemplate;
use App\Entity\ProductKnowledge;
use App\Enum\MailType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:seed', description: 'Legt Beispiel-Vorlagen und einen Produktwissens-Eintrag an (zum Anpassen).')]
final class SeedDemoCommand extends Command
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        if ($this->em->getRepository(EmailTemplate::class)->count([]) > 0) {
            $io->note('Es existieren bereits Vorlagen – nichts angelegt.');

            return Command::SUCCESS;
        }

        $this->template('Akquise A – Problem zuerst', MailType::Acquisition,
            'Weniger Verwaltungsaufwand bei {Unternehmen}',
            "Guten Tag {Ansprechpartner},\n\nin Unternehmen Ihrer Größe kosten manuelle Abläufe täglich viel Zeit. Genau dafür haben wir {Produkt} entwickelt: [konkreter Nutzen in einem Satz].\n\nHätten Sie diese Woche 15 Minuten für ein kurzes Gespräch?",
            'Beginne mit einem konkreten Problem der Branche des Kunden. Sachlich, kein Hype.');

        $this->template('Akquise B – Kurz & direkt', MailType::Acquisition,
            'Kurze Frage zu {Unternehmen}',
            "Guten Tag {Ansprechpartner},\n\nich bin auf {Unternehmen} aufmerksam geworden. Wir helfen Firmen aus der Branche {Branche}, [Nutzen]. Wäre ein kurzer Austausch für Sie interessant?",
            'Maximal 70 Wörter. Eine einzige Frage am Ende.');

        $this->template('Nachfass A – Freundliche Erinnerung', MailType::FollowUp,
            'Kurze Nachfrage',
            "Guten Tag {Ansprechpartner},\n\nich möchte kurz an meine letzte Nachricht anknüpfen. [Neuer Aspekt/Nutzen]. Falls das Thema gerade nicht passt, geben Sie mir gern einen kurzen Hinweis.",
            'Freundlich, ohne Druck, neuer Aspekt.');

        $k = new ProductKnowledge();
        $k->title = 'Produktüberblick (bitte anpassen)';
        $k->pinned = true;
        $k->content = "Produktname: [Name]\nZielgruppe: [z. B. KMU mit 10–250 Mitarbeitern]\nKernfunktionen:\n- [Funktion 1 und Nutzen]\n- [Funktion 2 und Nutzen]\nPreismodell: [z. B. ab 29 € pro Nutzer/Monat]\nBesonderheiten: [DSGVO, Hosting in Deutschland, Schnittstellen ...]\nTypische Einwände und Antworten:\n- [Einwand] → [Antwort]";
        $this->em->persist($k);

        $this->em->flush();
        $io->success('Beispieldaten angelegt. Passe Vorlagen und Produktwissen im Frontend an!');

        return Command::SUCCESS;
    }

    private function template(string $name, MailType $type, string $subject, string $body, string $instructions): void
    {
        $t = new EmailTemplate();
        $t->name = $name;
        $t->type = $type;
        $t->subject = $subject;
        $t->body = $body;
        $t->instructions = $instructions;
        $this->em->persist($t);
    }
}
