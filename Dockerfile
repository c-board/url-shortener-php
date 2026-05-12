FROM php:8.3-cli-alpine

WORKDIR /app

RUN apk add --no-cache postgresql-dev \
    && docker-php-ext-install pdo_pgsql

COPY . .

EXPOSE 8080

CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-8080} -t public public/index.php"]
