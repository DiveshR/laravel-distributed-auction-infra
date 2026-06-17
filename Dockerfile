FROM serversideup/php:8.4-frankenphp

USER root
WORKDIR /var/www/html

# Copy codebase
COPY . .

# Correct application folder permissions for the web user
RUN chown -R www-data:www-data /var/www/html

USER www-data

# Install dependencies using pre-baked Composer
RUN composer install --no-interaction --optimize-autoloader

# Safely pass the instance variable to PHP worker processes
ENV VARIABLES_TO_EXPORT="INSTANCE_NAME"