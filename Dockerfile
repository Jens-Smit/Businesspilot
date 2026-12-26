# syntax=docker/dockerfile:1

##############################################################################
# Businesspilot – Laufzeit-Image (PHP 8.4-FPM + nginx, Produktionsmodus)
#
# Bau:   docker build -t businesspilot .
# Start: docker compose up -d   (siehe docker-compose.yaml)
##############################################################################

# --- Stage 1: Abhaengigkeiten installieren und Assets bauen ------------------
FROM composer:2 AS build

WORKDIR /app

# Erst nur die Manifeste: Composer-Layer bleibt bei Code-Aenderungen im Cache
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-interaction --no-progress \
    --optimize-autoloader

# Zweite Ebene: Rest des Projekts (Vendor-Layer bleibt unveraendert)
COPY . .

# Symfony-Skripte (assets:install, importmap:install inkl. JS-Vendor) laufen
# mit vollem Projekt; cache:clear des Build-Env wird im Runtime-Stage ersetzt
RUN composer dump-autoload --no-dev --optimize \
    && composer run auto-scripts || true \
    && bin/console tailwind:build --no-interaction \
    && bin/console asset-map:compile --no-interaction

# --- Stage 2: Laufzeit-Image (PHP-FPM + nginx, verwaltet via Supervisor) -----
FROM php:8.4-fpm AS runtime

# PHP-Erweiterungen: PostgreSQL (Produktions-DB) und SQLite (Fallback/Tools);
# nginx als Webserver, Supervisor fuehrt nginx und php-fpm gemeinsam aus
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev nginx supervisor \
    && docker-php-ext-install pdo_pgsql opcache \
    && rm -rf /var/lib/apt/lists/*

# PHP-Limits: Voice-Uploads bis 5 MiB erlauben, OPcache fuer Produktion
RUN { \
      echo 'upload_max_filesize = 6M'; \
      echo 'post_max_size = 8M'; \
      echo 'opcache.validate_timestamps = 0'; \
      echo 'opcache.memory_consumption = 256'; \
      echo 'realpath_cache_size = 4096K'; \
      echo 'realpath_cache_ttl = 600'; \
    } > /usr/local/etc/php/conf.d/zz-app.ini

COPY docker/nginx.conf /etc/nginx/sites-available/default
COPY docker/supervisord.conf /etc/supervisor/conf.d/businesspilot.conf
RUN rm -f /etc/nginx/sites-enabled/default \
    && ln -s /etc/nginx/sites-available/default /etc/nginx/sites-enabled/default

WORKDIR /var/www/html

COPY --from=build /app .

# Produktions-Cache bauen; echte Secrets/Env-Variablen werden erst zur Laufzeit
# injiziert (docker-compose), hier nur harmlose Build-Defaults
RUN APP_ENV=prod APP_SECRET=build-not-a-secret php bin/console cache:warmup --no-interaction

COPY docker/php-entrypoint.sh /usr/local/bin/php-entrypoint.sh
RUN chmod +x /usr/local/bin/php-entrypoint.sh

EXPOSE 80

ENTRYPOINT ["php-entrypoint.sh"]
# Web-Container: nginx + php-fpm; Worker ueberschreiben den Command (siehe compose)
CMD ["supervisord", "-c", "/etc/supervisor/supervisord.conf", "-n"]
