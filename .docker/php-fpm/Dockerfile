FROM php:8.2-fpm

# Set working directory
WORKDIR /var/www

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libicu-dev \
    zip \
    unzip \
    libpq-dev \
    libssl-dev \
    libbz2-dev

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_pgsql mbstring exif pcntl bcmath gd zip intl opcache

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Create system user to run Composer and Artisan
RUN useradd -G www-data,root -u 1000 -d /home/appuser appuser || exit 0
RUN mkdir -p /home/appuser/.composer && \
    chown -R appuser:appuser /home/appuser

# Set working directory
WORKDIR /var/www

EXPOSE 9000

CMD ["php-fpm"]
