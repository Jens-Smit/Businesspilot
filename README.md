# Businesspilot – lokales KI-Kundenmanagement (Symfony 7.4 · PHP 8.4 · Symfony AI 0.14 · Mistral)

## Was das System macht

| Bereich | Funktion |
|---|---|
| Kunden | Anlegen/Bearbeiten/Löschen mit Unternehmen, Adresse, Mitarbeiter, Sitzplätze, Beschreibung, Digitalisierungsquote, Lead-Bewertung, Status u. v. m.; **CSV-Import** (Trennzeichen & Encoding werden erkannt, Dubletten-Erkennung, Fehlerbericht) |
| Mails | IMAP-Abruf (nur lesen), Posteingang / Entwürfe / Gesendet, Entwürfe bearbeiten, löschen, **senden nur per Klick des Users** (POST + CSRF) |
| KI (Mistral Small) | Individuelle Akquise-, Nachfass- und Antwort-**Entwürfe** aus Vorlagen + Kundendaten + Produktwissen |
| **Jarvis** (Dashboard) | Zentraler Sprach-Assistent über alle Bereiche: Frage per Text oder Mikrofon (Mistral STT), Antwort als Text und automatisch vorgelesen (Browser-Sprachausgabe). Jarvis führt **keine Aktionen** aus – Versand und Veröffentlichung bleiben manuell |
| Automatik | **06:00 Uhr**: 10 neue Akquise-Entwürfe + fällige Nachfass-Entwürfe. 05:30: KI-Auswertung. Alle 10 Min.: Mails abrufen & Antworten klassifizieren |
| Lead-Management | Status wird bei Antworten automatisch angepasst (Interesse, Absage, Abmeldung → Opt-out), Score-Berechnung, Dashboard |
| Optimierung | A/B-Test der Vorlagen (Bandit-Auswahl), KI-Erkenntnisse fließen in neue Entwürfe ein, KI schlägt neue Vorlage vor (Übernahme per Klick) |
| Produktwissen | Wissensbasis im Frontend; angeheftete Einträge gehen immer in den Prompt, der Rest über das KI-Tool `product_knowledge` |
| Marketing | **Beitragsplan** (KI-Themenvorschläge aus GastroOS + Hilfe-Wissensbasis, per Prompt anpassbar), LinkedIn-Post und Blogpost als **Entwürfe** inkl. je einem generierten Bild, Vorschau mit Ausführungsdatum und KI-Anpassung, **Veröffentlichung nur nach Freigabe** durch den Scheduler (Blog-API auf jenssmit.de, LinkedIn-REST-API) |
| Support | **Eigenes Support-Postfach** (getrennter IMAP/SMTP-Account), Tickets aus eingehenden Mails, KI-Triage (Kategorie, Priorität, Zusammenfassung), Antwort-**Entwürfe** aus der GastroOS-Hilfe-Wissensbasis, GitHub-Issue-**Entwürfe** bei Fehlern/Verbesserungswünschen; **Versand und Issue-Erstellung nur per Freigabe im Support-Dashboard** (POST + CSRF) |
| Zugang | **Formular-Login**: Registrierung unter `/register` (nach Erstkontakt über `REGISTRATION_OPEN=0` abschaltbar), Anmeldung unter `/login`, Abmelden über die Seitenleiste; alle Seiten außer Login/Registrierung erfordern eine Anmeldung (CSRF-geschützt, Brute-Force-Drosselung) |

**Sicherheitsprinzip:** Die KI und der Scheduler erzeugen ausschließlich Entwürfe. Gesendet wird nur über
`App\Service\Mail\EmailSender` (`MailController::send()`, Vertrieb) bzw. `App\Service\Support\SupportMailSender`
(`SupportController::replySend()`, Support), GitHub-Issues legt ausschließlich `App\Service\Support\GithubIssueCreator`
an (`SupportController::issueCreate()`); Marketing-Beiträge veröffentlicht ausschließlich der Scheduler `App\Service\Marketing\MarketingPublisher`
(`PublishMarketingCommand`, alle 15 Min.) zum freigegebenen Ausführungsdatum – alternativ der Retry-Button im Marketing-Dashboard. Alle genannten Aktionen laufen nur über POST-Requests mit CSRF-Token.

---

## 1. Voraussetzungen

* PHP **8.4** mit: `ctype iconv mbstring intl openssl fileinfo xml dom libxml curl pdo_sqlite sqlite3`
  (**ext-imap wird nicht benötigt** – es wurde aus PHP 8.4 entfernt; wir nutzen `webklex/php-imap`)
* Composer 2, [Symfony CLI](https://symfony.com/download) (empfohlen)
* Mistral API-Key (https://console.mistral.ai)
* Optional zum gefahrlosen Testen des Versands: [Mailpit](https://mailpit.axllent.org) (fängt Mails lokal ab)

## 2. Projekt anlegen & Pakete installieren

```bash
composer create-project symfony/skeleton:"7.4.*" businesspilot
cd businesspilot

composer require symfony/orm-pack symfony/twig-bundle symfony/form symfony/validator \
    symfony/security-csrf symfony/mailer symfony/messenger symfony/scheduler \
    symfony/asset symfony/asset-mapper symfony/http-client symfony/monolog-bundle \
    symfonycasts/tailwind-bundle webklex/php-imap

composer require symfony/ai-bundle:^0.14 symfony/ai-agent symfony/ai-mistral-platform
```

*Bei Rückfragen zu Flex-Rezepten „y" wählen; bei der Frage nach Docker-Konfiguration „n".*
Falls Composer `^0.14` für ein Paket nicht auflösen kann, lass bei `symfony/ai-agent` und `symfony/ai-mistral-platform`
die Versionsangabe weg (diese Bridges werden separat versioniert) und achte darauf, dass `symfony/ai-bundle` auf 0.14.x steht
(`composer show symfony/ai-bundle`).

## 3. Dateien einfügen (WICHTIG: erst NACH Schritt 2, damit Rezept-Dateien überschrieben werden)

Entpacke das ZIP und kopiere den Inhalt von `businesspilot/` in dein Projekt – gleiche Ordnerstruktur, vorhandene Dateien überschreiben:

| Aus dem ZIP | Ziel im Projekt |
|---|---|
| `src/**` (Entity, Enum, Repository, Controller, Form, Command, Twig, Service, Kernel.php) | `src/` |
| `templates/**` | `templates/` (überschreibt `base.html.twig`) |
| `assets/styles/app.css`, `assets/app.js` | `assets/` |
| `config/services.yaml` | `config/services.yaml` (überschreiben) |
| `config/packages/ai.yaml, framework.yaml, messenger.yaml, twig.yaml` | `config/packages/` (überschreiben) |
| `.symfony.local.yaml` | Projektwurzel |
| Inhalt von `env.append.txt` | ans Ende von **`.env.local`** (neu anlegen) |

## 4. Konfiguration (`.env.local`)

```dotenv
MISTRAL_API_KEY=dein-key
MAIL_FROM_ADDRESS=vertrieb@deine-domain.de
MAIL_FROM_NAME="Dein Name"
MAIL_SIGNATURE="Dein Name\nFirma GmbH\nTel. ...\nWenn Sie keine weiteren Nachrichten wünschen, antworten Sie mit „Abmelden“."
PRODUCT_NAME="DeinSaaS"

# Versand (SMTP) – zum Testen Mailpit:
MAILER_DSN=smtp://127.0.0.1:1025
# produktiv z. B.: MAILER_DSN="smtp://benutzer:passwort@smtp.provider.de:587"

# Empfang (IMAP) – Sonderzeichen im Passwort in einfache Anführungszeichen setzen
IMAP_HOST=imap.provider.de
IMAP_PORT=993
IMAP_ENCRYPTION=ssl
IMAP_USERNAME=vertrieb@deine-domain.de
IMAP_PASSWORD='geheim'
IMAP_VALIDATE_CERT=true
```

Bei Gmail/Outlook/GMX: App-Passwort bzw. IMAP/SMTP-Zugang im Postfach aktivieren.
Parameter wie Tageslimit (10), Nachfass-Abstand (4 Tage), max. Nachfass-Mails (2) stehen in `config/services.yaml`.

## 5. Datenbank (SQLite, keine Installation nötig)

```bash
php bin/console doctrine:migrations:migrate -n
php bin/console app:seed          # Beispiel-Vorlagen + Produktwissen-Eintrag (danach im Frontend anpassen)
```

## 6a. Alternativ: Kompletter Stack per Docker (nginx + PHP-FPM + PostgreSQL)

Alle Container mit einem Befehl – Web, Scheduler-Worker, Async-Worker und Datenbank:

```bash
# Secrets als Umgebungsvariablen setzen (nie committen)
export APP_SECRET=$(openssl rand -hex 32)
export MISTRAL_API_KEY=...            # weitere Secrets optional via .env.docker (siehe .env.docker.example)

docker compose up -d                 # baut das Image, startet postgres, app und beide Worker
```

- Aufruf: `http://127.0.0.1:8008` – der Web-Port ist bewusst nur auf localhost gebunden.
- Beim Start des `app`-Containers werden die Doctrine-Migrationen automatisch ausgeführt.
- Dienste: `postgres` (Fachdatenbank), `app` (nginx + PHP 8.4-FPM), `worker-scheduler`
  (Zeitpläne: Mail-Abruf, Marketing-Veröffentlichung, KI-Auswertung), `worker-async`
  (Agenten-/Meeting-/Voice-Jobs der 2.0-Architektur).
- Weitere App-Secrets (SMTP, IMAP, GitHub, LinkedIn …) als `.env.docker` neben die
  `docker-compose.yaml` legen (Vorlage: `.env.docker.example`); compose lädt die Datei automatisch.
- Logs: `docker compose logs -f app worker-async` · Stop: `docker compose down`
  (Daten bleiben in den Volumes `pgdata` und `var_data`).

## 6. Tailwind bauen & starten

```bash
php bin/console tailwind:build          # einmalig
symfony server:start                    # startet Webserver + Tailwind-Watcher + Scheduler (Worker aus .symfony.local.yaml)
```

Ohne Symfony CLI in vier Terminals:

```bash
php -S 127.0.0.1:8000 -t public
php bin/console tailwind:build --watch
php bin/console messenger:consume scheduler_default -vv
php bin/console messenger:consume async -vv
```

Öffnen: `http://127.0.0.1:8000` bzw. im lokalen Netzwerk `http://server-ip:8000`. Die App läuft bewusst nicht im
öffentlichen Internet: Den Server nur im lokalen Netzwerk erreichbar machen (Bindung auf 127.0.0.1 oder LAN-Adresse/SSH-Tunnel).
Der Zugang ist trotzdem geschützt – alle Seiten außer `/login` und `/register` erfordern eine Anmeldung
(siehe „Zugriffsschutz" in den Hinweisen).

Nach dem ersten Konto die Registrierung schließen: in `.env.local` den Schalter `REGISTRATION_OPEN=0` setzen – `/register` leitet dann zur Anmeldung um. Zum Anlegen weiterer Konten `REGISTRATION_OPEN=1` setzen.

## 7. Erste Schritte

1. **Konto anlegen:** Beim ersten Aufruf unter `/register` ein Benutzerkonto anlegen (Name, E-Mail, Passwort) – danach Anmeldung über `/login`, Abmelden über die Seitenleiste. Danach die Registrierung schließen (`REGISTRATION_OPEN=0` in `.env.local`), damit nur dieses Konto Zugang hat.
2. **Produktwissen** pflegen (Menü „Produktwissen", Eintrag „angeheftet" lassen).
3. **Vorlagen** prüfen/anpassen.
4. **Kunden → CSV-Import** (Beispiel-CSV zum Download auf der Import-Seite).
5. Dashboard → **„Entwürfe jetzt vorbereiten"** (oder warten bis 06:00) → **Entwürfe** prüfen → **„Jetzt senden"**.
6. Antworten: automatisch alle 10 Min. oder **„Mails abrufen"**. Status, Zusammenfassung und Antwort-Entwurf entstehen automatisch.

## 8. Nützliche Befehle

```bash
php bin/console app:daily-prepare [--limit=10] [--force]   # Entwürfe manuell vorbereiten
php bin/console app:mail:fetch                              # IMAP abrufen + Antworten verarbeiten
php bin/console app:ai:optimize                             # KI-Auswertung (ab 10 gesendeten Mails)
php bin/console ai:agent:call mailer                        # Agent im Terminal testen
php bin/console debug:scheduler                             # geplante Aufgaben anzeigen
```

**Hinweis Scheduler:** Die wiederkehrenden Aufgaben sind über `#[AsPeriodicTask]`/`#[AsCronTask]`-Attribute auf den
Console-Commands registriert (`debug:scheduler` zeigt sie an). Der Scheduler läuft nur, solange der Worker läuft
(also Rechner an); verpasste Läufe werden nachgeholt (stateful). Die tägliche Entwurfs-Neuerzeugung
(`app:daily-prepare`) ist bewusst NICHT geplant und passiert nur über den Dashboard-Button oder CLI.

**Hinweis Realtime (2.0):** Meeting-Live-Updates laufen über Server-Sent Events (`/meetings/{id}/stream`)
mit Event-Replay aus der Datenbank (`/meetings/{id}/events?after={sequence}`). Bewusste Entscheidung gegen
Mercure für den ersten Stand: Die App läuft lokal ohne zusätzliche Hub-Infrastruktur, die DB bleibt die
Wahrheit, und der Client lädt nach Verbindungsabbruch über den Sequenz-Cursor lückenlos nach. Ein Wechsel auf
Mercure (private Topics) ist später ohne Domänenänderung möglich, da Events bereits persistent mit Sequenznummer
vorliegen.

**Hinweis Messenger:** Für asynchrone Jobs (Agent-/Voice-Aufgaben der 2.0-Architektur) läuft ein separater Worker
`php bin/console messenger:consume async -vv`. Nicht verarbeitbare Nachrichten landen im `failed`-Transport
(`php bin/console messenger:failed:show`), mit bis zu 3 Retries und exponentiellem Backoff.

**Hinweis Voice (2.0):** Die Meeting-Ansicht kann Audio aufnehmen (Aufnahme-Button, max. 5 MiB) und lässt es vom
`worker-async` transkribieren; das Transkript erscheint als Nachricht, die Audio-Rohdaten werden danach gelöscht.
Dafür nutzt `App\Service\Voice\MistralSpeechToText` die Mistral Transcriptions API
(`POST https://api.mistral.ai/v1/audio/transcriptions`, multipart mit `model` und `file`).
Voraussetzung ist `MISTRAL_API_KEY`; optional steuert `STT_MODEL` das Modell (Default `voxtral-mini-transcribe-3`)
und `STT_LANGUAGE` (z. B. `de`) die Sprache – ohne `STT_LANGUAGE` erkennt das Modell sie automatisch.
Ohne API-Key meldet der Adapter einen klaren Fehler, der Textchat bleibt voll nutzbar.

## 9. Hinweise

* **Rechtliches (Deutschland):** E-Mail-Werbung an Gewerbetreibende ist nach § 7 UWG ohne (mutmaßliche) Einwilligung heikel;
  Kaltakquise per E-Mail ist in der Regel unzulässig. Prüfe deinen Anwendungsfall (ggf. Rechtsberatung). Die App respektiert Opt-outs
  (Abmeldungen werden von der KI erkannt, der Kunde bekommt keine Entwürfe mehr, Senden wird blockiert).
* **DSGVO:** Kundendaten werden zur Erstellung der Entwürfe an Mistral (EU-Anbieter) übermittelt.
* **Struktur der KI-Konfiguration:** `config/packages/ai.yaml` – vier Agents (`mailer`, `support` und `marketer` mit Tool, `analyst` ohne Tools), Modell `mistral-small-latest`.
* **Fehlersuche:** `var/log/dev.log`; Fehler bei KI-Aufrufen erscheinen als Flash-Meldung. Mistral-Rate-Limits werden durch Pausen/Retry abgefedert.
* **Zugriffsschutz:** Formular-Login mit CSRF-Schutz; alle Seiten außer `/login` und `/register` erfordern eine Anmeldung,
  der Abmelde-Knopf sitzt unten in der Seitenleiste, Passwörter werden gehasht gespeichert. Für den Betrieb im lokalen Netzwerk den
  Server auf die LAN-Adresse binden oder per SSH-Tunnel freigeben – nie öffentlich ins Internet. Der Login schützt den Zugang,
  ersetzt aber keine Transportverschlüsselung im Netzwerk: für den LAN-Betrieb einen SSH-Tunnel nutzen oder einen Reverse-Proxy mit TLS (z. B. Caddy) vorschalten. Fehlgeschlagene Anmeldeversuche werden gedrosselt (max. 5 je Konto und IP in 15 Minuten), die Registrierung lässt sich über `REGISTRATION_OPEN` schließen.

## 10. Support Pilot

Der Support Pilot bearbeitet Kundenanfragen aus einem **eigenen Support-Postfach** (völlig getrennt vom Vertriebs-Postfach):

1. **Empfang:** `app:support:mail:fetch` (Scheduler: alle 10 Min. oder Button im Support-Dashboard) liest das Postfach
   per IMAP (nur lesend, Mails bleiben liegen). Aus jeder neuen Mail wird ein Ticket; Antworten auf frühere Support-Mails
   werden über `In-Reply-To` dem bestehenden Ticket zugeordnet, bekannte Absender werden mit dem Kundenstamm verknüpft.
2. **KI-Triage (Mistral):** Kategorie, Priorität und Zusammenfassung; der Support-Agent `support` erstellt daraus einen
   **Antwort-Entwurf** auf Basis der **Wissensbasis aus dem GastroOS_help-Repository** (`help-content.json`: Anleitungen,
   Tabellen, FAQ, Kontaktinfos). Angeheftete Einträge fließen immer in den Prompt, der Rest wird über das Tool `support_knowledge` abgerufen.
3. **Issue-Entwurf:** Erkennt die KI einen **Fehler** oder **Verbesserungswunsch**, legt sie zusätzlich einen **GitHub-Issue-Entwurf** an.
4. **Freigabe (Human-in-the-Loop):** Antwort- und Issue-Entwürfe liegen im Support-Dashboard und im Ticket im Status
   „Freigabe erforderlich". Erst der bewusste Klick (`Freigeben & senden` bzw. `Freigeben & Issue erstellen`, POST + CSRF-Token)
   versendet die Antwort über das Support-SMTP-Konto bzw. erstellt das Issue auf GitHub. Ablehnen und Bearbeiten ist jederzeit möglich.

### Konfiguration (`.env.local` ergänzen)

```dotenv
# Support-Postfach
SUPPORT_MAIL_FROM_ADDRESS=support@deine-domain.de
SUPPORT_MAIL_FROM_NAME="GastroOS Support"
SUPPORT_SIGNATURE="Dein Name\nGastroOS Support\nTel. ..."
SUPPORT_DEFAULT_ASSIGNEE="Dein Name"

# Versand über das Support-Konto (SMTP) – zum Testen: smtp://127.0.0.1:1025
SUPPORT_MAILER_DSN="smtp://benutzer:passwort@smtp.provider.de:587"

# Empfang (IMAP), analog zum Vertriebs-Postfach
SUPPORT_IMAP_HOST=imap.provider.de
SUPPORT_IMAP_PORT=993
SUPPORT_IMAP_ENCRYPTION=ssl
SUPPORT_IMAP_USERNAME=support@deine-domain.de
SUPPORT_IMAP_PASSWORD='geheim'
SUPPORT_IMAP_VALIDATE_CERT=true

# GitHub-Issues: Personal Access Token mit „repo“-Recht (classic) bzw. Issues-Schreibrecht
GITHUB_TOKEN=ghp_dein-token
GITHUB_ISSUE_REPO=Jens-Smit/GastroOS
```

### Befehle

```bash
php bin/console app:support:mail:fetch        # Support-Postfach abrufen + KI-Triage (Scheduler: alle 10 Min.)
php bin/console app:support:sync-knowledge    # GastroOS-Hilfe in die Wissensbasis laden (Scheduler: täglich)
```

Nach dem Auschecken einmalig ausführen:

```bash
php bin/console doctrine:migrations:migrate -n
php bin/console app:support:sync-knowledge
```

### Hinweise

* Die Wissensbasis (Menü „Support-Wissen") lässt sich zusätzlich manuell pflegen; manuelle Einträge bleiben beim Sync unberührt.
* Der Versand nutzt den getrennten Transport `support` (`SUPPORT_MAILER_DSN`): `SupportMailSender` setzt dafür den `X-Transport`-Header, den Symfony vor dem Versand entfernt; der Vertrieb bleibt auf `MAILER_DSN` (Transport `main`).
* GitHub-Zugangsdaten niemals committen – nur in `.env.local` oder als echte Umgebungsvariable setzen.

## 11. Marketing Pilot

Der Marketing Pilot plant und veröffentlicht Content für GastroOS auf Basis der GastroOS-Wissensbasis (Menü „Support-Wissen"):

1. **Beitragsplan:** Die KI erstellt Themenvorschläge (Titel, Beschreibung, Zielgruppe, Keywords, Timing-Empfehlung) aus GastroOS und der Hilfe-Wissensbasis. Über das **Prompt-Fenster** im Marketing-Dashboard passt du den Plan an – ohne Anweisung wird neu geplant, mit Anweisung werden die offenen Vorschläge ersetzt; Vorschläge mit bereits erzeugten Beiträgen bleiben als Verlauf erhalten.
2. **Beiträge erzeugen:** Jeder Themenvorschlag hat die Buttons **LinkedIn-Post** und **Blogpost**. Der Agent `marketer` schreibt den Beitrag und erzeugt über Pollinations automatisch **ein Bild pro Beitrag** (1200x630, unter `public/uploads/marketing/`). Anschließend geht es sofort zur **Vorschau**.
3. **Vorschau & Freigabe:** In der Vorschau trägst du **Ausführungsdatum und Uhrzeit** ein und gibst den Beitrag frei (`Freigeben & planen`) oder lässt ihn per **Prompt von der KI anpassen**; das Bild kann bei Bedarf neu generiert werden. Nach der Freigabe landest du wieder im Marketing-Dashboard mit dem Beitragsplan (nach Ausführungsdatum sortiert), den Themenvorschlägen und dem Prompt-Fenster.
4. **Veröffentlichung:** Ausschließlich der Scheduler `app:marketing:publish` (alle 15 Min.) veröffentlicht freigegebene Beiträge zum Ausführungsdatum – Blogposts über die **JensSmit_v_1.0-API** (https://jenssmit.de: Login per JWT-Cookie, `POST /api/posts` mit Titel, HTML, Kategorie und Titelbild; der Beitrag ist dort unmittelbar öffentlich), LinkedIn-Posts über die **LinkedIn-REST-API** (inkl. Bild-Upload). Schlägt die Veröffentlichung fehl, erscheint der Beitrag mit Fehlermeldung und **Retry-Button** im Beitragsplan.

### Konfiguration (`.env.local` ergänzen)

```dotenv
# GastroOS-Produktseite (Link in Beiträgen)
PRODUCT_URL=https://app.visiongastro.de

# Blog-Veröffentlichung (JensSmit_v_1.0-API)
BLOG_API_URL=https://jenssmit.de
BLOG_API_EMAIL=dein-login@jenssmit.de
BLOG_API_PASSWORD='geheim'
BLOG_CATEGORY_NAME=GastroOS
BLOG_POST_URL_PATTERN=https://jenssmit.de/blog/{slug}

# LinkedIn (Developer-App mit Produkt „Share on LinkedIn", Scope w_member_social)
LINKEDIN_CLIENT_ID=
LINKEDIN_CLIENT_SECRET=
LINKEDIN_ACCESS_TOKEN=
LINKEDIN_REFRESH_TOKEN=
LINKEDIN_PERSON_URN=
```

### LinkedIn-Developer-App einrichten

1. App auf https://www.linkedin.com/developers/apps anlegen und das Produkt **„Share on LinkedIn"** hinzufügen (Scope `w_member_social`).
2. Einmalig einen **Refresh-Token** über den OAuth-Flow (mit `offline_access`) besorgen und `LINKEDIN_CLIENT_ID`, `LINKEDIN_CLIENT_SECRET`, `LINKEDIN_REFRESH_TOKEN` sowie `LINKEDIN_PERSON_URN` (Format `urn:li:person:{id}`) in `.env.local` setzen.
3. Der Access-Token wird automatisch erneuert; das rotierende Refresh-Token wird in `var/marketing_linkedin.json` persistiert.

### Befehle

```bash
php bin/console app:marketing:publish    # freigegebene Beiträge zum Ausführungsdatum veröffentlichen (Scheduler: alle 15 Min.)
```

Nach dem Auschecken einmalig ausführen:

```bash
php bin/console doctrine:migrations:migrate -n
```

### Hinweise

* Beitragsbilder werden über Pollinations (https://image.pollinations.ai) generiert – kein API-Key erforderlich; sie liegen unter `public/uploads/marketing/`.
* Blog-Zugangsdaten und LinkedIn-Tokens niemals committen – nur in `.env.local` oder als echte Umgebungsvariable setzen.
* Sicherheitsprinzip: Die KI erzeugt ausschließlich Entwürfe; veröffentlicht wird nur der Scheduler zum freigegebenen Ausführungsdatum oder der Retry-Button (POST + CSRF-Token).
