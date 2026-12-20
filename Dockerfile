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

FROM node:22-bookworm-slim AS node_deps

WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci

FROM base AS application

COPY --from=dependencies /app/vendor ./vendor
COPY . .

# Demo database is baked into the image so public pages work without an external DB.
# Set APP_KEY and DB_* env vars at runtime for a managed production deployment.
RUN mkdir -p database storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && composer dump-autoload --no-dev --classmap-authoritative \
    && touch database/database.sqlite \
    && BUILD_KEY="$(php artisan key:generate --show)" \
    && DB_CONNECTION=sqlite DB_DATABASE=/app/database/database.sqlite \
       APP_KEY="${BUILD_KEY}" \
       php artisan migrate --force \
    && DB_CONNECTION=sqlite DB_DATABASE=/app/database/database.sqlite \
       APP_KEY="${BUILD_KEY}" \
       php artisan db:seed --force \
    && php artisan storage:link --force

FROM application AS assets

COPY --from=node_deps /usr/local/bin/node /usr/local/bin/node
COPY --from=node_deps /usr/local/lib/node_modules /usr/local/lib/node_modules
COPY --from=node_deps /app/node_modules ./node_modules

RUN ln -sf /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm \
    && ln -sf /usr/local/lib/node_modules/npm/bin/npx-cli.js /usr/local/bin/npx \
    && BUILD_KEY="$(php artisan key:generate --show)" \
    && DB_CONNECTION=sqlite DB_DATABASE=/app/database/database.sqlite \
       APP_KEY="${BUILD_KEY}" \
       npm run build

FROM base AS runtime

COPY --from=application --chown=www-data:www-data /app /app
COPY --from=assets --chown=www-data:www-data /app/public/build /app/public/build
COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && chown -R www-data:www-data /app/storage /app/bootstrap/cache /app/database \
    && setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

# Production deployments (e.g. Vercel) MUST set APP_KEY via runtime environment
# variables, and set DB_* env vars to connect a persistent managed database.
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
