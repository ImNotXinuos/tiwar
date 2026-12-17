FROM php:8.4-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" mysqli pdo_mysql gd zip opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Keep the PHP-Apache image's default DocumentRoot (/var/www/html).
# The previous sed replacement escaped the variable and wrote the literal
# "$APACHE_DOCUMENT_ROOT" into Apache config, causing every request to return 403.
COPY . /var/www/html/
RUN echo "short_open_tag=On" > /usr/local/etc/php/conf.d/zz-legacy-game.ini \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80
