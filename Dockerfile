
FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*
RUN printf "display_errors=Off\nlog_errors=On\nerror_log=/var/www/logs/errors.log\nerror_reporting=E_ALL\n" > /usr/local/etc/php/conf.d/errors.ini
COPY public/ /var/www/html/
COPY config/ /var/www/config/
COPY data/ /var/www/data/
RUN mkdir -p /var/www/logs && ln -sf /dev/stderr /var/www/logs/errors.log