FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --ignore-platform-reqs

FROM php:8.3-apache
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
COPY --from=vendor /app/vendor ./vendor
RUN rm -f bootstrap/cache/*.php database/database.sqlite \
 && mkdir -p bootstrap/cache database storage/logs storage/framework/sessions storage/framework/views storage/framework/cache/data \
 && composer dump-autoload --optimize --no-dev \
 && touch database/database.sqlite \
 && chown -R www-data:www-data storage bootstrap/cache database \
 && printf '%s\n' '<VirtualHost *:${PORT}>' ' DocumentRoot /var/www/html/public' ' SetEnvIf X-Forwarded-Proto https HTTPS=on' ' <Directory /var/www/html/public>' '  Require all granted' '  FallbackResource /index.php' ' </Directory>' '</VirtualHost>' > /etc/apache2/sites-available/000-default.conf \
 && echo 'Listen ${PORT}' > /etc/apache2/ports.conf
ENV PORT=10000 APP_ENV=production APP_DEBUG=false DB_CONNECTION=sqlite SESSION_DRIVER=file CACHE_STORE=file LOG_CHANNEL=stderr
CMD ["sh","-c","php artisan migrate --seed --force && chown -R www-data:www-data database storage && exec apache2-foreground"]
