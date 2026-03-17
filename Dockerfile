FROM php:8.1-apache

# Install extensions for PDO MySQL
RUN apt-get update && apt-get install -y libzip-dev zip unzip && \
    docker-php-ext-install pdo pdo_mysql mysqli && \
    a2enmod rewrite && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

# Copy application
COPY . /var/www/html/

# Ensure permissions for uploads
RUN chown -R www-data:www-data /var/www/html && chmod -R 755 /var/www/html

EXPOSE 80

CMD ["apache2-foreground"]
