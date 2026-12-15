FROM richarvey/nginx-php-fpm:3.1.6

COPY . .
RUN rm -f .env && composer install --no-dev --optimize-autoloader
RUN chmod -R 775 storage bootstrap/cache && sed -i 's/\r$//' scripts/00-laravel-deploy.sh && chmod +x scripts/00-laravel-deploy.sh

# Image config
ENV SKIP_COMPOSER 1
ENV WEBROOT /var/www/html/public
ENV PHP_ERRORS_STDERR 1
ENV RUN_SCRIPTS 1
ENV REAL_IP_HEADER 1

# Laravel config
ENV APP_ENV production
ENV APP_DEBUG false
ENV LOG_CHANNEL stderr

# Allow composer to run as root
ENV COMPOSER_ALLOW_SUPERUSER 1

CMD ["/start.sh"]