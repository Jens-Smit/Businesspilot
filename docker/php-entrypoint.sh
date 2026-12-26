#!/bin/sh
# Entry-Point fuer alle Businesspilot-Container (Web und Worker).
# Fuehrt Datenbank-Migrationen einmalig aus und startet danach den eigentlichen
# Prozess. Worker starten danach messenger:consume, der Web-Container Apache.

set -e

echo "[entrypoint] Warte auf Datenbank und fuehre Migrationen aus..."
php bin/console doctrine:migrations:migrate --no-interaction --no-debug

echo "[entrypoint] Starte: $@"
exec "$@"
