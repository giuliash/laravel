
# MovieHub - Laravel Movie Catalog

## Features
- Login & Register
- 40 seeded movies
- Movie cards with poster image
- Mark movies as watched
- Responsive modern UI
- SQLite/MySQL compatible

## Installation
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
