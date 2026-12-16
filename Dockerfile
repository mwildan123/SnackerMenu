FROM php:8.2-apache

# Install system dependencies & PHP extensions required by Laravel (MySQL & PostgreSQL)
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libonig-dev libpq-dev \
    && docker-php-ext-install mbstring zip pdo_mysql pdo_pgsql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Point Apache DocumentRoot to Laravel's public/ directory and allow .htaccess overrides
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && printf "<Directory /var/www/html/public>\n\tAllowOverride All\n\tRequire all granted\n</Directory>\n" > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel \
    && printf "upload_max_filesize = 10M\npost_max_size = 12M\n" > /usr/local/etc/php/conf.d/uploads.ini

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs bootstrap/cache \
    && composer install --no-dev --optimize-autoloader --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache

# Bind Apache to Render's dynamic $PORT, run migrations, cache config/routes/views, and start Apache
CMD sh -c "sed -ri \"s/Listen [0-9]+/Listen \${PORT:-10000}/g\" /etc/apache2/ports.conf && sed -ri \"s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:\${PORT:-10000}>/g\" /etc/apache2/sites-available/000-default.conf && (php artisan migrate --force || true) && php artisan config:cache && php artisan route:cache && php artisan view:cache && apache2-foreground"
