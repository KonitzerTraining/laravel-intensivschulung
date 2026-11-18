# Apache mit PHP 8.4 für Entwicklung und Schulung
# → Handbuch 1.3 „Die Container im Überblick“
FROM php:8.4-apache

# Systembibliotheken für die PHP-Erweiterungen
RUN apt-get update && apt-get install -y --no-install-recommends \
        libpq-dev libicu-dev libzip-dev libpng-dev libldap2-dev unzip git \
    && rm -rf /var/lib/apt/lists/*

# PHP-Erweiterungen: PostgreSQL, MariaDB, Excel (zip, gd), Mehrsprachigkeit (intl), LDAP
RUN docker-php-ext-install pdo_pgsql pdo_mysql intl zip gd bcmath ldap

# Xdebug zum schrittweisen Debuggen aus PhpStorm (Port 9003)
RUN pecl install xdebug && docker-php-ext-enable xdebug
COPY xdebug.ini /usr/local/etc/php/conf.d/zz-xdebug.ini

# Composer aus dem offiziellen Image übernehmen
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Laravel liefert alles über public/index.php aus
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && a2enmod rewrite

WORKDIR /var/www/html
