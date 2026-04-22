FROM php:8.2-fpm

# Install PHP extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Install additional tools for SSRF testing
RUN apt-get update && apt-get install -y \
    curl \
    && rm -rf /var/lib/apt/lists/*

# Configure PHP for vulnerable settings (intentional)
RUN echo "allow_url_fopen = On" >> /usr/local/etc/php/conf.d/vulnerable.ini \
    && echo "allow_url_include = On" >> /usr/local/etc/php/conf.d/vulnerable.ini \
    && echo "display_errors = On" >> /usr/local/etc/php/conf.d/vulnerable.ini \
    && echo "file_uploads = On" >> /usr/local/etc/php/conf.d/vulnerable.ini \
    && echo "upload_max_filesize = 10M" >> /usr/local/etc/php/conf.d/vulnerable.ini

# Set working directory
WORKDIR /var/www/html

# Set permissions
RUN chown -R www-data:www-data /var/www/html
