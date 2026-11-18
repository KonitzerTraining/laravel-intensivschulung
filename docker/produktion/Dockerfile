# Produktions-Image: mehrstufiger Build, am Ende nur Apache + PHP + fertiger Code
# Bauen (im Ordner Demos_und_Uebungen):
#   docker build -f docker/produktion/Dockerfile -t beschwerden:1.0 beschwerden
# → Handbuch 19.4 „Docker-Image und Konfiguration je Umgebung“

# Stufe 1: CSS und JavaScript mit Node bauen
FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# Stufe 2: PHP-Abhängigkeiten ohne Entwicklungspakete
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --no-dev

# Stufe 3: Laufzeit-Image
FROM php:8.4-apache
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev libicu-dev libzip-dev libpng-dev libldap2-dev \
    && docker-php-ext-install pdo_pgsql pdo_mysql intl zip gd bcmath ldap opcache \
    && rm -rf /var/lib/apt/lists/* \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf && a2enmod rewrite headers

WORKDIR /var/www/html
COPY --from=vendor /app ./
COPY --from=assets /app/public/build ./public/build
RUN chown -R www-data:www-data storage bootstrap/cache

# Konfiguration kommt zur Laufzeit über Umgebungsvariablen (APP_KEY, DB_HOST, …), nie ins Image
ENV APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr
