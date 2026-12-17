FROM php:8.4-apache
RUN apt-get update && apt-get install -y --no-install-recommends \
    libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" mysqli pdo_mysql gd zip opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*
# The official PHP Apache image already serves /var/www/html.
# Keep its default DocumentRoot; replacing it with an escaped environment
# variable makes Apache treat "$APACHE_DOCUMENT_ROOT" as a literal path.
COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html
EXPOSE 80
