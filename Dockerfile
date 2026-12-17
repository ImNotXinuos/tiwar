FROM php:8.4-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev libpq-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" mysqli pdo_mysql pdo_pgsql pgsql gd zip opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Keep the official Apache DocumentRoot (/var/www/html).
# Do not rewrite Apache configuration with sed: the previous escaped
# variable replacement produced /etc/apache2/$APACHE_DOCUMENT_ROOT and 403s.
COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
