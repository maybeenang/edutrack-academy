FROM dunglas/frankenphp:latest-php8.3

RUN install-php-extensions pdo_mysql mbstring pcntl bcmath gd zip redis intl

WORKDIR /var/www/public

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction || true

COPY . .
RUN composer dump-autoload --optimize --no-interaction || true

RUN php artisan config:clear || true && php artisan route:clear || true

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
