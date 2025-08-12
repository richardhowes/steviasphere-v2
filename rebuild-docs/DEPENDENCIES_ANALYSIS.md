# Dependencies Analysis - Legacy System

Generated on: $(date)

## Table of Contents
1. [PHP Dependencies (Composer)](#php-dependencies-composer)
2. [JavaScript Dependencies (NPM)](#javascript-dependencies-npm)
3. [Configuration Files](#configuration-files)
4. [Environment Variables](#environment-variables)
5. [External Services](#external-services)

---

## PHP Dependencies (Composer)

### Required Packages
```json
"php": "^8.2"
"endroid/qr-code": "^5.0"
"inertiajs/inertia-laravel": "^2.0"
"intervention/image": "^3.11"
"laravel/framework": "^12.0"
"laravel/tinker": "^2.10.1"
"laravel/workos": "^0.1.0"
"league/csv": "^9.22"
"simplesoftwareio/simple-qrcode": "^4.2"
"spatie/laravel-backup": "^9.2"
"spatie/laravel-pdf": "^1.5"
"spatie/laravel-permission": "^6.16"
"tightenco/ziggy": "^2.4"
```

### Dev Packages
```json
"barryvdh/laravel-debugbar": "^3.15"
"fakerphp/faker": "^1.23"
"laravel/pail": "^1.2.2"
"laravel/pint": "^1.18"
"laravel/sail": "^1.41"
"mockery/mockery": "^1.6"
"nunomaduro/collision": "^8.6"
"pestphp/pest": "^3.7"
"pestphp/pest-plugin-drift": "^3.0"
"pestphp/pest-plugin-laravel": "^3.1"
```

## JavaScript Dependencies (NPM)

### Production Dependencies
```json
"@headlessui/vue": "^1.7.23"
"@heroicons/vue": "^2.2.0"
"@inertiajs/vue3": "^2.0.0-beta.3"
"@tailwindcss/forms": "^0.5.3"
"@types/leaflet": "^1.9.16"
"@types/leaflet-draw": "^1.0.11"
"@types/node": "^22.10.2"
"@types/ziggy-js": "^1.3.3"
"@vee-validate/zod": "^4.15.0"
"@vitejs/plugin-vue": "^5.2.1"
"@vue-leaflet/vue-leaflet": "^0.10.1"
"@vueuse/core": "^12.8.2"
"@workos-inc/node": "^7.39.0"
"autoprefixer": "^10.4.20"
"chart.js": "^4.4.8"
"class-variance-authority": "^0.7.1"
"clsx": "^2.1.1"
"concurrently": "^9.0.1"
"date-fns": "^4.1.0"
"laravel-vite-plugin": "^1.0"
"leaflet": "^1.9.4"
"leaflet-draw": "^1.0.4"
"lucide": "^0.468.0"
"lucide-vue-next": "^0.468.0"
"puppeteer": "^24.6.1"
"radix-vue": "^1.9.11"
"reka-ui": "^2.1.0"
"tailwind-merge": "^2.6.0"
"tailwindcss": "^3.4.1"
"tailwindcss-animate": "^1.0.7"
"typescript": "^5.2.2"
"vee-validate": "^4.15.0"
"vite": "^6.0.3"
"vue": "^3.5.13"
"vue-chartjs": "^5.3.2"
"vue-pdf-embed": "^2.1.2"
"vue-tsc": "^2.2.0"
"vue3-carousel": "^0.14.0"
"ziggy-js": "^2.4.2"
"zod": "^3.24.2"
```

### Dev Dependencies
```json
"@eslint/js": "^9.19.0"
"@vue/eslint-config-typescript": "^14.3.0"
"eslint": "^9.17.0"
"eslint-config-prettier": "^10.0.1"
"eslint-plugin-vue": "^9.32.0"
"prettier": "^3.4.2"
"prettier-plugin-organize-imports": "^4.1.0"
"prettier-plugin-tailwindcss": "^0.6.9"
"typescript-eslint": "^8.23.0"
```

## Configuration Files

### Available Config Files
```
app.php
auth.php
backup.php
cache.php
database.php
filesystems.php
logging.php
mail.php
permission.php
queue.php
services.php
session.php
snappy.php
```

## Environment Variables

### Variables Used in .env.example
```bash
APP_DEBUG
APP_ENV
APP_FAKER_LOCALE
APP_FALLBACK_LOCALE
APP_KEY
APP_LOCALE
APP_MAINTENANCE_DRIVER
APP_NAME
APP_URL
AWS_ACCESS_KEY_ID
AWS_BUCKET
AWS_DEFAULT_REGION
AWS_SECRET_ACCESS_KEY
AWS_USE_PATH_STYLE_ENDPOINT
BCRYPT_ROUNDS
BROADCAST_CONNECTION
CACHE_STORE
DB_CONNECTION
FILESYSTEM_DISK
LOG_CHANNEL
LOG_DEPRECATIONS_CHANNEL
LOG_LEVEL
LOG_STACK
MAIL_FROM_ADDRESS
MAIL_FROM_NAME
MAIL_HOST
MAIL_MAILER
MAIL_PASSWORD
MAIL_PORT
MAIL_SCHEME
MAIL_USERNAME
MEMCACHED_HOST
PHP_CLI_SERVER_WORKERS
QUEUE_CONNECTION
REDIS_CLIENT
REDIS_HOST
REDIS_PASSWORD
REDIS_PORT
SESSION_DOMAIN
SESSION_DRIVER
SESSION_ENCRYPT
SESSION_LIFETIME
SESSION_PATH
USE_LARAVEL_AUTH
VITE_APP_NAME
WORKOS_API_KEY
WORKOS_CLIENT_ID
WORKOS_REDIRECT_URL
```

## External Services

### Configured Services
```php
    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    'resend' => [
        'key' => env('RESEND_KEY'),
    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
    'workos' => [
        'client_id' => env('WORKOS_CLIENT_ID'),
        'secret' => env('WORKOS_API_KEY'),
        'redirect_url' => env('WORKOS_REDIRECT_URL'),
    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    'weather' => [
        'api_key' => env('WEATHER_API_KEY', 'lDYzrwTCCaxxZMzJPCJCiY9WU4A7zCjLcj4gO2opfxkVuxMw0Df9Fz0sp8Tw3pZG'),
        'api_url' => env('WEATHER_API_URL', 'https://www.irricheck.co.za/api/wostevia.php'),
```

## Specific Integrations Found

- **WorkOS**: Enterprise SSO integration
### Spatie Packages
- spatie/laravel-backup
- spatie/laravel-pdf
- spatie/laravel-permission

### Queue Configuration
```php
    'default' => env('QUEUE_CONNECTION', 'database'),
```

### Cache Configuration
```php
    'default' => env('CACHE_STORE', 'database'),
```

### Broadcasting Configuration

