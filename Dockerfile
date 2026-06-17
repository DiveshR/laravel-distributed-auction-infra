# 1. Start with the optimized, Laravel-tailored PHP 8.4 FrankenPHP runner
FROM serversideup/php:8.4-frankenphp

# 2. Switch context to root temporarily just to copy files
USER root

# 3. Set the working directory to match the runner's home pathc
WORKDIR /var/www/html

# 4. Copy the application layer over
COPY . .

# 5. Correct file owner permissions so the web runner can manipulate folders safely
RUN chown -R www-data:www-data /var/www/html

# 6. Revert back to the secure, non-root user context
USER www-data

# 7. Run composer (It executes seamlessly on 8.4 with pre-baked tools)
RUN composer install --no-interaction --optimize-autoloader

# Serversideup handles exposing ports and executing the serving commands behind the scenes!