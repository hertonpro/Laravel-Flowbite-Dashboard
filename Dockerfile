# ---------------------------------------------------------------------------
# 1) Build des assets (Vite + Tailwind)
# ---------------------------------------------------------------------------
FROM node:20-alpine AS frontend-build
WORKDIR /app
COPY package.json package-lock.json* ./
RUN if [ -f package-lock.json ]; then npm ci; else npm install; fi
COPY vite.config.js postcss.config.js tailwind.config.js tailwind.public.config.js ./
COPY resources ./resources
# Tailwind scanne aussi app/**/*.php pour trouver les classes utilisées
COPY app ./app
RUN npm run build

# ---------------------------------------------------------------------------
# 2) Image PHP-FPM + Nginx
# ---------------------------------------------------------------------------
FROM php:8.2-fpm

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        nginx \
        unzip \
        sqlite3 \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libwebp-dev \
        libzip-dev \
        libsqlite3-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) pdo_sqlite zip gd bcmath opcache exif \
    && mkdir -p /run/nginx /var/run/php \
    && rm -rf /var/lib/apt/lists/*

# PHP-FPM sur socket Unix
RUN { \
      echo '[www]'; \
      echo 'listen = /var/run/php/php-fpm.sock'; \
      echo 'listen.owner = www-data'; \
      echo 'listen.group = www-data'; \
      echo 'listen.mode = 0660'; \
    } > /usr/local/etc/php-fpm.d/zz-docker.conf

COPY docker/php/uploads.ini /usr/local/etc/php/conf.d/zz-uploads.ini
COPY docker/nginx/default.conf /etc/nginx/sites-available/default
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i "s/\r\$//" /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Dépendances PHP d'abord (cache Docker)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader

COPY . .
RUN composer dump-autoload --optimize --no-dev \
    && php artisan package:discover --ansi

COPY --from=frontend-build /app/public/build ./public/build

# --- Données de départ (copiées dans les volumes au 1er démarrage seulement) ---
#  - base SQLite actuelle
#  - photos envoyées depuis l'admin
#  - anciennes images du blog (storage/app/public)
RUN mkdir -p /opt/seed/images public/uploads \
    && { cp docker/seed/database.sqlite /opt/seed/database.sqlite 2>/dev/null || true; } \
    && for d in awards realizations solutions; do \
         mkdir -p public/images/$d/uploads; \
         cp -a public/images/$d/uploads /opt/seed/images/$d; \
       done \
    && cp -a public/uploads /opt/seed/uploads \
    && cp -a storage/app /opt/seed/storage-app \
    && rm -rf public/storage \
    && mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data \
               storage/logs bootstrap/cache database/data \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 775 storage bootstrap/cache database/data

EXPOSE 80
CMD ["/usr/local/bin/entrypoint.sh"]
