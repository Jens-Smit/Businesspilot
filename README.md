
---

## 10. LinkedIn-Integration

**Funktionen:** OAuth-Verbindung mit dem eigenen LinkedIn-Profil, Beiträge verfassen und veröffentlichen,
Beitragskommentare abrufen und beantworten, Kontakte (1st-degree) direkt anschreiben, Kontaktanfragen versenden.
Wie beim E-Mail-Versand gilt: jede schreibende Aktion läuft bewusst über POST + CSRF-Token durch einen Klick des Users.

### Einrichtung

1. LinkedIn-App anlegen: <https://www.linkedin.com/developers/apps> – Produkt „Share on LinkedIn“ hinzufügen
   (liefert die Scopes `openid profile w_member_social r_member_social`).
2. In der App unter „Auth“ die Redirect-URL hinterlegen (z. B. `https://deine-domain.de/linkedin/callback`,
   lokal wird auch `http://localhost:8000/linkedin/callback` akzeptiert).
3. Credentials in `.env.local` eintragen:

```dotenv
LINKEDIN_CLIENT_ID=deine-client-id
LINKEDIN_CLIENT_SECRET=dein-client-secret
LINKEDIN_API_VERSION=202606
```

4. Migration ausführen: `php bin/console doctrine:migrations:migrate -n`
   (die Migration `Version20261016100000` liegt bei; alternativ `doctrine:migrations:diff`).
5. Menü „LinkedIn“ → **Mit LinkedIn verbinden** → Berechtigungen bestätigen → fertig.

### Wie die Berechtigungen funktionieren

| Scope | Funktion | Verfügbarkeit |
|---|---|---|
| `openid, profile` | Profilname, E-Mail des verbundenen Nutzers | sofort |
| `w_member_social` | Beiträge veröffentlichen, auf Kommentare antworten | sofort (Produkt „Share on LinkedIn“) |
| `r_member_social` | Kommentare zu eigenen Beiträgen abrufen | sofort |
| `rw_messages` | Nachrichten lesen/schreiben, Kontaktanfragen versenden | **benötigt LinkedIn-Produktzugang (Developer Enterprise)** – muss beantragt werden |

**Wichtig:** Das Messaging- und Invitations-API (`rw_messages`) ist von LinkedIn nur nach Beantragung und Prüfung
zugänglich. Ohne Freigabe meldet die API bei diesen Funktionen einen 403-Fehler – die App zeigt diesen Fehler dann
als Flash-Meldung an. Beiträge veröffentlichen und Kommentare beantworten funktionieren dagegen ohne Sonderfreigabe.

### Token-Laufzeiten

Access-Token: 60 Tage (wird ab 24 h vor Ablauf automatisch per Refresh-Token erneuert, solange die App genutzt wird).
Refresh-Token: 200 Tage – danach muss einmal neu verbunden werden (Klick auf „Mit LinkedIn verbinden“).

### Rechtliches

Kontaktanfragen und Nachrichten an Personen ohne bestehende Beziehung sind datenschutzrechtlich heikel
(UWG/DSGVO). Die App speichert Token und Verläufe lokal in deiner eigenen Datenbank; ein Disconnect löscht
Konto, Tokens und alle gespeicherten LinkedIn-Daten.
