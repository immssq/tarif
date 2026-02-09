FROM php:7.3.33-fpm

# Install dependensi sistem dan ekstensi PHP untuk Laravel & MySQL
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    curl \
    && docker-php-ext-install zip

# Install ekstensi pdo_mysql untuk koneksi ke database
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

WORKDIR /var/www
