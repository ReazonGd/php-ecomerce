FROM php:8.2-apache
RUN a2enmod rewrite

# ← tambahkan ini supaya .htaccess dibaca Apache
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli
RUN docker-php-ext-install pdo pdo_mysql
ENV APACHE_DOCUMENT_ROOT /var/www/html
WORKDIR /var/www/html