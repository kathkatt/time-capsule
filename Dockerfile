# Production image for the Time Capsule app on Render's free Docker plan.
# Dependencies are shipped in the committed vendor/ directory, so no dependency
# installation step runs during the Docker build (keeps the 512MB build in memory).
FROM php:8.4-apache

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# 1. PHP extensions via the official helper image (installs system libs too).
COPY --from=mlocati/php-extension-installer:latest /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions \
        pdo_mysql \
        gd \
        zip \
        mbstring \
        bcmath \
        intl \
        opcache

# Surface fatal errors in the browser and Render logs while debugging.
RUN echo "display_errors = On\nerror_reporting = E_ALL\nlog_errors = On\nerror_log = /dev/stderr" > /usr/local/etc/php/conf.d/errors.ini

# 2. Apache: public DocumentRoot, rewrite support, and a stable ServerName.
RUN a2enmod rewrite \
    && echo 'ServerName localhost' >> /etc/apache2/apache2.conf \
    && sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}/!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf

WORKDIR /var/www/html

# 3. Copy the whole project — including the committed vendor/ directory.
COPY . .

# 4. Make Laravel's writable directories owned by Apache's user.
RUN mkdir -p storage/app/public/capsules \
             storage/framework/cache/data \
             storage/framework/sessions \
             storage/framework/views \
             storage/logs \
             bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

# 5. Startup: storage link, migrations, then Apache in the foreground.
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
