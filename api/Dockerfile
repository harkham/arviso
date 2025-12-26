FROM php:8.4-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libjpeg-dev \
    libwebp-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libicu-dev \
    zip \
    unzip \
    python3 \
    python3-pip \
    wget \
    xz-utils \
    libxrender1 \
    libxi6 \
    libxxf86vm1 \
    libxfixes3 \
    libgl1 \
    libglu1-mesa

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Download and install official Blender (with USD support)
RUN wget -q https://download.blender.org/release/Blender4.2/blender-4.2.4-linux-x64.tar.xz -O /tmp/blender.tar.xz && \
    tar -xf /tmp/blender.tar.xz -C /opt/ && \
    rm /tmp/blender.tar.xz && \
    ln -s /opt/blender-4.2.4-linux-x64/blender /usr/local/bin/blender

# Configure GD with WebP, JPEG, and Freetype support
RUN docker-php-ext-configure gd --with-webp --with-jpeg --with-freetype

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd intl

# Install PHP Redis extension for queue worker
RUN pecl install redis && docker-php-ext-enable redis

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Custom PHP settings
COPY api/uploads.ini /usr/local/etc/php/conf.d/uploads.ini

# Set working directory
WORKDIR /var/www/html

# Create system user to run Composer and Artisan Commands
RUN useradd -G www-data,root -u 1000 -d /home/dev dev
RUN mkdir -p /home/dev/.composer && \
    chown -R dev:dev /home/dev

USER dev
