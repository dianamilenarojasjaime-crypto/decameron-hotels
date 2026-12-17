FROM php:8.3-cli

# Dependencias del sistema y extensiones PHP requeridas (PostgreSQL, SQLite para tests)
RUN apt-get update && apt-get install -y --no-install-recommends \
        libpq-dev \
        libzip-dev \
        unzip \
        git \
    && docker-php-ext-install pdo pdo_pgsql pgsql pdo_sqlite sqlite \
    && rm -rf /var/lib/apt/lists/*

# Composer oficial
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Instalar dependencias primero (aprovecha cache de capas)
COPY composer.json composer.lock* ./
RUN composer install --no-interaction --no-scripts --prefer-dist || \
    composer update --no-interaction --no-scripts --prefer-dist

COPY . .

# Preparar entorno de ejecucion
RUN cp .env.example .env && \
    php artisan key:generate --ansi || true

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
