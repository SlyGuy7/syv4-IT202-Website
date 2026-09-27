FROM php:8.3-apache

# PDO MySQL driver, clean URLs, and a production php.ini that doesn't advertise itself.
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite headers \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\nServerTokens Prod\nServerSignature Off\n' \
        > /etc/apache2/conf-available/app.conf \
    && a2enconf app \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf 'expose_php = Off\nsession.cookie_httponly = 1\n' > "$PHP_INI_DIR/conf.d/app.ini"

WORKDIR /var/www/html
COPY src ./src
COPY templates ./templates
COPY public ./public

HEALTHCHECK --interval=5s --timeout=3s --start-period=5s --retries=20 \
    CMD php -r 'exit(@file_get_contents("http://127.0.0.1/health") === "ok" ? 0 : 1);'
