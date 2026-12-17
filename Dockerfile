FROM php:8.4-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev libpq-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" gd zip opcache pgsql pdo_pgsql \
    && a2enmod rewrite headers \
    && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
    && rm -rf /var/lib/apt/lists/*

COPY . /var/www/html/
RUN echo "short_open_tag=On" > /usr/local/etc/php/conf.d/zz-legacy-game.ini \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80

# Run the bot scheduler alongside Apache; it is guarded by a PostgreSQL advisory lock.
CMD ["sh", "-c", "while true; do php /var/www/html/bots/worker.php || echo bot-worker-failed; sleep 15; done & exec apache2-foreground"]
