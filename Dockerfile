
# --------------------------------------------------
# Stage 1: Install Laravel dependencies
# --------------------------------------------------
FROM php:8.5-apache AS application-build

WORKDIR /var/www/html

# Install system libraries and PHP extensions
RUN apt-get update && apt-get install -y --no-install-recommends \
    libcurl4-openssl-dev \
    libonig-dev \
    libzip-dev \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        curl \
        zip \
        bcmath \
        pcntl \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy Composer dependency definitions
COPY composer.json composer.lock ./

# Install production dependencies without running Laravel scripts yet
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --no-scripts

# Copy Laravel application source
COPY . .

# Generate optimized autoload files and run Composer scripts
RUN composer dump-autoload \
    --no-dev \
    --optimize \
    --no-interaction


# --------------------------------------------------
# Stage 2: Build frontend assets
# --------------------------------------------------
FROM node:24.12.0-bookworm-slim AS frontend

WORKDIR /app

RUN npm install --global npm@11.6.2

COPY package.json package-lock.json ./
COPY .npmrc ./

RUN npm ci

COPY . .
COPY --from=application-build /var/www/html/vendor ./vendor
RUN npm run build


# --------------------------------------------------
# Stage 3: Assemble Laravel application
# --------------------------------------------------
FROM application-build AS application

# Copy compiled frontend assets
COPY --from=frontend /app/public/build ./public/build

# Configure Apache for Laravel
RUN a2enmod rewrite headers

RUN sed -ri \
    's!/var/www/html!/var/www/html/public!g' \
    /etc/apache2/sites-available/000-default.conf

RUN printf '\n<Directory /var/www/html/public>\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>\n' >> /etc/apache2/apache2.conf

# Set Laravel directory permissions
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwx storage bootstrap/cache

# Add production PHP configuration
RUN printf '%s\n' \
    'opcache.enable=1' \
    'opcache.memory_consumption=128' \
    'opcache.max_accelerated_files=10000' \
    'opcache.validate_timestamps=0' \
    > /usr/local/etc/php/conf.d/opcache-production.ini

# Configure container startup
COPY docker/entrypoint.sh /usr/local/bin/entrypoint

RUN chmod +x /usr/local/bin/entrypoint

EXPOSE 10000

ENTRYPOINT ["/usr/local/bin/entrypoint"]

CMD ["apache2-foreground"]
