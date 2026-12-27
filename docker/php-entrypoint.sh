#!/bin/sh
# Entry-Point fuer alle Businesspilot-Container (Web und Worker).
# Fuehrt Datenbank-Migrationen einmalig aus und startet danach den eigentlichen
# Prozess. Worker starten danach messenger:consume, der Web-Container Apache.

set -e

echo "[entrypoint] Warte auf Datenbank und fuehre Migrationen aus..."
php /var/www/html/docker/migrate-with-lock.php

echo "[entrypoint] Starte: $@"
exec "$@"
