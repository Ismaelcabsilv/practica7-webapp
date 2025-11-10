FROM php:8.2-apache

RUN docker-php-ext-install mysqli

COPY src/ /var/www/html/

RUN echo "display_errors=On\nerror_reporting=E_ALL" > /usr/local/etc/php/conf.d/dev.ini

EXPOSE 80
