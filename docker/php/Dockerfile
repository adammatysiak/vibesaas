FROM php:8.3-fpm-alpine
RUN apk add --no-cache bash git icu-dev libpq-dev linux-headers nodejs npm oniguruma-dev postgresql-client $PHPIZE_DEPS \
    && docker-php-ext-install intl mbstring pcntl pdo pdo_pgsql posix \
    && pecl install redis \
    && docker-php-ext-enable redis
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
