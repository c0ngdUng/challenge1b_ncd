FROM dunglas/frankenphp:1-php8.4-bookworm
RUN install-php-extensions pdo_mysql mbstring intl zip opcache
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /app
COPY . .
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod +x docker/start.sh
COPY docker/php.ini /usr/local/etc/php/conf.d/classroom.ini
COPY docker/Caddyfile /etc/frankenphp/Caddyfile
EXPOSE 8080
ENTRYPOINT ["sh", "/app/docker/start.sh"]
