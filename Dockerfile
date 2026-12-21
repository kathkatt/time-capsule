# Production image for the Time Capsule app on Render's free Docker plan.
FROM php:8.2-apache

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public \
    COMPOSER_ALLOW_SUPERUSER=1

# 1. System libraries + PHP extensions. Installed before Composer/app code.
RUN apt-get update && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libonig-dev \
        libicu-dev \
        libxml2-dev \
        libcurl4-openssl-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        zip \
        gd \
        mbstring \
        bcmath \
        intl \
        xml \
        dom \
        simplexml \
        xmlwriter \
        xmlreader \
        curl \
    && rm -rf /var/lib/apt/lists/*

# 2. Composer binary from the official image (copied after extensions).
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 3. Apache: public DocumentRoot, rewrite support, and a ServerName to avoid
#    the "Could not reliably determine the server's fully qualified domain name" warning.
RUN a2enmod rewrite \
    && echo 'ServerName localhost' >> /etc/apache2/apache2.conf \
    && sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}/!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf

WORKDIR /var/www/html

# 4. Composer manifests first for layer caching, then the full app so artisan
#    exists when Composer runs post-autoload scripts (package:discover).
COPY composer.json composer.lock ./
COPY . .

RUN composer install \
        --no-dev \
        --prefer-dist \
        --no-interaction \
        --optimize-autoloader \
        --ignore-platform-reqs \
    && mkdir -p storage/app/public/capsules \
               storage/framework/cache/data \
               storage/framework/sessions \
               storage/framework/views \
               storage/logs \
               bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
