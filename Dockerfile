# Dockerfile
FROM dunglas/frankenphp:php8.4 AS base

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

EXPOSE 8080

# Use standard Laravel development server (simpler and more reliable)
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8080"]

