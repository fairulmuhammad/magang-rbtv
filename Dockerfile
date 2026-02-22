# Dockerfile
# =============================================================================
# Multi-mode: supports both development and production
#
#   Development (default):
#     docker compose up -d
#     → Uses php artisan serve with file watching via volume mounts
#
#   Production (FrankenPHP Worker Mode):
#     docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d
#     → Uses FrankenPHP native Caddyfile with worker mode, opcache, JIT
# =============================================================================

FROM dunglas/frankenphp:php8.4 AS base

# Build argument: "dev" (default) or "prod"
ARG APP_ENV=dev

WORKDIR /app

# Install required system packages and Redis PHP extension
RUN apt-get update && apt-get install -y \
    curl \
    unzip \
    git \
    libicu-dev \
    libzip-dev \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && docker-php-ext-install intl zip pdo pdo_mysql mysqli \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && rm -rf /var/lib/apt/lists/*

# Install Composer globally
RUN curl -sS https://getcomposer.org/installer | php && \
    mv composer.phar /usr/local/bin/composer

# Copy the rest of the app
COPY . .

# Install dependencies including dev (for Telescope and other dev tools)
RUN composer install --optimize-autoloader --no-scripts

# Now run the post-install scripts
RUN composer run-script post-autoload-dump

# Create storage symlink for public file access
RUN php artisan storage:link

# Set permissions for Laravel storage and cache
RUN chmod -R 775 storage bootstrap/cache

# =============================================================================
# Environment-specific configuration
# =============================================================================

# Copy PHP ini based on environment
# Dev: opcache disabled, errors displayed (existing behavior)
# Prod: opcache + JIT enabled, errors logged
COPY docker/conf/php-${APP_ENV}.ini /usr/local/etc/php/conf.d/zz-app.ini

# Copy Caddyfile for FrankenPHP (used only in prod mode)
COPY Caddyfile /etc/caddy/Caddyfile

EXPOSE 8080

# Default: development server (same as before — nothing breaks)
# Production overrides this via docker-compose.prod.yml
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8080"]

