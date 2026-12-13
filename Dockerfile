FROM dunglas/frankenphp:1-php8.4-bookworm AS base

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions intl zip pdo_sqlite pdo_mysql bcmath gd

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

FROM base AS dependencies

COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-interaction \
        --no-progress \
        --no-scripts \
        --optimize-autoloader \
        --prefer-dist

FROM base AS application

COPY --from=dependencies /app/vendor ./vendor
COPY . .

# Demo database is baked into the image so public pages work without an external DB.
# Set DB_* env vars to use a managed database in production.
RUN composer dump-autoload --no-dev --classmap-authoritative \
    && mkdir -p database \
    && touch database/database.sqlite \
    && DB_CONNECTION=sqlite DB_DATABASE=/app/database/database.sqlite \
       APP_KEY=base64:+nSKpsjX/5G5yzm/Nkd87tcfXnSTbFTfkhzgcGWDh8s= \
       php artisan migrate --force \
    && DB_CONNECTION=sqlite DB_DATABASE=/app/database/database.sqlite \
       APP_KEY=base64:+nSKpsjX/5G5yzm/Nkd87tcfXnSTbFTfkhzgcGWDh8s= \
       php artisan db:seed --force \
    && php artisan storage:link --force

FROM base AS runtime

COPY --from=application --chown=www-data:www-data /app /app
COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && chown -R www-data:www-data /app/storage /app/bootstrap/cache /app/database \
    && setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    DB_CONNECTION=sqlite \
    DB_DATABASE=/app/database/database.sqlite \
    SESSION_DRIVER=cookie \
    CACHE_STORE=database \
    QUEUE_CONNECTION=sync \
    FILESYSTEM_DISK=public \
    INERTIA_SSR_ENABLED=false

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
