
FROM php:8.2-apache

WORKDIR /var/www/html

# Install PDO MySQL and CA certificates
RUN apt-get update \
    && apt-get install -y ca-certificates \
    && docker-php-ext-install pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Copy project files, including certs/ca.pem
COPY . /var/www/html/

# Apache configuration
ENV PORT=10000

RUN a2enmod rewrite \
    && chown -R www-data:www-data /var/www/html

EXPOSE 10000

CMD ["bash", "-c", "sed -i \"s/Listen 80/Listen ${PORT}/\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
