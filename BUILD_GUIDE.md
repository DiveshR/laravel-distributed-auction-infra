# Laravel Scaled Architecture with FrankenPHP

← [Back to README](./README.md)

---

## 📑 Table of Contents

- [Step 1: Create the Laravel-Optimized FrankenPHP Runner](#step-1-create-the-laravel-optimized-frankenphp-runner-dockerfile)
- [Step 2: Configure the Nginx Load Balancer](#step-2-configure-the-nginx-load-balancer-nginxconf)
- [Step 3: Configure Environment Variables](#step-3-configure-environment-variables-env)
- [Step 4: Configure Read/Write Splitting](#step-4-configure-readwrite-splitting-configdatabasephp)
- [Step 5: Configure Infrastructure](#step-5-configure-infrastructure-docker-composeyml)
- [Step 6: Verification Route](#step-6-verification-route-routeswebphp)
- [Build & Run](#build--run)
- [Verify Load Balancing](#verify-load-balancing)

---

# Laravel Scaled Architecture with FrankenPHP

## Step 1: Create the Laravel-Optimized FrankenPHP Runner (`Dockerfile`)

Create a `Dockerfile` in your project root.

```dockerfile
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
```

## Step 2: Configure the Nginx Load Balancer (`nginx.conf`)

Create an `nginx.conf` file in your project root.

```nginx
events {
    worker_connections 1024;
}

http {
    upstream laravel_servers {
        server auction_app_1:8080;
        server auction_app_2:8080;
    }

    server {
        listen 80;

        location / {
            proxy_pass http://laravel_servers;

            proxy_set_header Host $host;
            proxy_set_header X-Real-IP $remote_addr;
            proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        }
    }
}
```

## Step 3: Configure Environment Variables (`.env`)

```ini
APP_ENV=local
APP_DEBUG=true
APP_KEY=base64_PasteYourGeneratedKeyHere==

DB_CONNECTION=mysql
DB_HOST=auction_db
DB_PORT=3306
DB_DATABASE=auction_system
DB_USERNAME=sail
DB_PASSWORD=password

DB_READ_HOST=auction_db
DB_WRITE_HOST=auction_db

REDIS_HOST=auction_cache
```

## Step 4: Configure Read/Write Splitting (`config/database.php`)

```php
'mysql' => [
    'driver' => 'mysql',

    'read' => [
        'host' => [env('DB_READ_HOST', '127.0.0.1')],
    ],

    'write' => [
        'host' => [env('DB_WRITE_HOST', '127.0.0.1')],
    ],

    'sticky' => true,

    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_DATABASE', 'forge'),
    'username' => env('DB_USERNAME', 'forge'),
    'password' => env('DB_PASSWORD', ''),
],
```

## Step 5: Configure Infrastructure (`docker-compose.yml`)

```yaml
# Paste your complete docker-compose.yml here
```

## Step 6: Verification Route (`routes/web.php`)

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Hello from your scaled system!',
        'handled_by' => env('INSTANCE_NAME', 'Unknown Server')
    ]);
});
```

# Build & Run

## Start Containers

```bash
docker compose down -v
docker compose up -d --build
```

## Generate Application Key

```bash
docker compose exec auction_app_1 php artisan key:generate
```

## Clear Configuration Cache

```bash
docker compose exec auction_app_1 php artisan config:clear
docker compose exec auction_app_2 php artisan config:clear
```

## Run Migrations

```bash
docker compose exec auction_app_1 php artisan migrate
```

# Verify Load Balancing

Open:

```text
http://localhost:8080
```

Refresh several times.

Expected responses:

```json
{
    "message": "Hello from your scaled system!",
    "handled_by": "App-Server-One"
}
```

```json
{
    "message": "Hello from your scaled system!",
    "handled_by": "App-Server-Two"
}
```

If the `handled_by` value changes between requests, traffic is being distributed across multiple Laravel application servers.
