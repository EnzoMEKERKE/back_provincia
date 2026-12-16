FROM php:8.4-apache

ENV APP_ENV=prod \
    APP_DEBUG=0 \
    PORT=10000 \
    DEFAULT_URI=http://localhost

RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev libpq-dev unzip \
    && docker-php-ext-install intl pdo_pgsql opcache \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo_mysql

# Apache lit le port fourni par Render au démarrage.
RUN echo 'Listen ${PORT}' > /etc/apache2/ports.conf \
    && printf '%s\n' \
        '<VirtualHost *:${PORT}>' \
        '    DocumentRoot /var/www/html/public' \
        '    <Directory /var/www/html/public>' \
        '        Options -Indexes' \
        '        FallbackResource /index.php' \
        '    </Directory>' \
        '</VirtualHost>' > /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY composer.json composer.lock symfony.lock ./
COPY bin/ bin/
COPY config/ config/
COPY migrations/ migrations/
COPY public/ public/
COPY src/ src/

# Les variables de production sont fournies par Render.
RUN touch .env \
    && COMPOSER_ALLOW_SUPERUSER=1 composer install \
        --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts \
    && mkdir -p var/cache var/log \
    && chown -R www-data:www-data var \
    && apache2ctl configtest

EXPOSE 10000
CMD ["apache2-foreground"]
