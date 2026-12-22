
# ==================================================
# STAGE 1: BUILD FRONTEND
# ==================================================
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package.json package-lock.json ./

RUN npm ci

COPY . .

RUN npm run build


# ==================================================
# STAGE 2: PHP 8.4 + APACHE + LARAVEL
# ==================================================
FROM php:8.4-apache

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# Instalasi library dan ekstensi PHP.
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    curl \
    unzip \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    && docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        bcmath \
        intl \
        gd \
        zip \
        mbstring \
        exif \
        opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Mengambil Composer.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Menyalin source code Laravel.
COPY . .

# Menyalin hasil build Vite.
COPY --from=frontend /app/public/build /var/www/html/public/build

# Menginstal dependency produksi Laravel.
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

# Mengarahkan Apache ke folder public Laravel.
RUN sed -ri \
    's!/var/www/html!/var/www/html/public!g' \
    /etc/apache2/sites-available/000-default.conf \
    && printf '%s\n' \
    '<Directory /var/www/html/public>' \
    '    AllowOverride All' \
    '    Require all granted' \
    '</Directory>' \
    > /etc/apache2/conf-available/laravel-public.conf \
    && a2enconf laravel-public

# Konfigurasi PHP produksi.
RUN printf '%s\n' \
    'memory_limit=256M' \
    'upload_max_filesize=8M' \
    'post_max_size=12M' \
    'max_execution_time=120' \
    'date.timezone=Asia/Jakarta' \
    'opcache.enable=1' \
    'opcache.memory_consumption=128' \
    'opcache.interned_strings_buffer=16' \
    'opcache.max_accelerated_files=20000' \
    'opcache.validate_timestamps=0' \
    > /usr/local/etc/php/conf.d/simak-production.ini

# Menyiapkan direktori Laravel.
RUN mkdir -p \
    storage/app/private \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

# Entry point untuk menyesuaikan port Render.
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 10000

CMD ["/usr/local/bin/entrypoint.sh"]
