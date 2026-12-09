FROM php:8.3-apache

# Install dependency sistem dan ekstensi PHP.
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        intl \
        mysqli \
        pdo_mysql \
        zip \
        gd \
    && rm -rf /var/lib/apt/lists/*

# Aktifkan modul Apache.
RUN a2enmod rewrite headers

# Install Composer.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Arahkan DocumentRoot Apache ke folder public CI4.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri \
    's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/000-default.conf \
    /etc/apache2/sites-available/default-ssl.conf

# Izinkan Apache membaca file .htaccess.
RUN printf '%s\n' \
    '<Directory /var/www/html/public>' \
    '    Options FollowSymLinks' \
    '    AllowOverride All' \
    '    Require all granted' \
    '</Directory>' \
    > /etc/apache2/conf-available/ci4.conf \
    && a2enconf ci4

WORKDIR /var/www/html

EXPOSE 80