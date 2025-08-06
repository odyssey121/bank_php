FROM php:8.2-fpm

ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/

RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip

RUN chmod +x /usr/local/bin/install-php-extensions




RUN install-php-extensions gd xdebug sockets

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
WORKDIR /app


COPY src src
COPY cmd .
COPY composer.json .
RUN composer install --no-dev --no-interaction --no-autoloader --no-scripts
RUN composer dump-autoload --optimize


