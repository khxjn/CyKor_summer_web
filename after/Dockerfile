FROM php:apache

# Install dependencies
RUN apt-get update && apt-get install -y \
    curl \
    libcurl4-openssl-dev \
    && docker-php-ext-install mysqli curl \
    && docker-php-ext-enable mysqli curl

WORKDIR /var/www/html
EXPOSE 80
CMD ["apache2-foreground"]
