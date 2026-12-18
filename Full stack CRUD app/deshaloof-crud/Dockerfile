# Optional deployment: Render / Sliplane / AWS ECS
FROM php:8.2-apache
RUN docker-php-ext-install pdo_mysql \
 && printf '<DirectoryMatch "/var/www/html/(inc|sql|certs)">\n  Require all denied\n</DirectoryMatch>\n' > /etc/apache2/conf-available/deny-private.conf \
 && a2enconf deny-private
COPY . /var/www/html/
EXPOSE 80
