
FROM php:8.3-apache

WORKDIR /var/www/html

# Install PHP MySQL extension
RUN docker-php-ext-install mysqli

# Copy application files
COPY . .

EXPOSE 80
