# SPICE TIDES — Part 1: database layer

## ERD
```mermaid
erDiagram
    users ||--o{ game_sessions : plays
    users |o--o{ ar_marker_logs : scans
    islands ||--o{ spice_cards : holds
    islands ||--o{ game_sessions : hosts
    islands ||--o{ ar_marker_logs : records
    ship_cards
    role_cards
```

## 1. Create the project
Laravel 11 is past security support, so Composer blocks it by default.
These steps lift that block for this project only.

    composer create-project laravel/laravel:^11.0 spice-tides --no-install --no-scripts
    cd spice-tides
    composer config policy.advisories.block false
    composer config audit.block-insecure false   # for Composer 2.9
    composer install
    cp -n .env.example .env
    php artisan key:generate

## 2. Create the database (in the `mysql` shell, as root)

    CREATE DATABASE spice_tides CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    CREATE USER 'spice'@'localhost' IDENTIFIED BY 'change-me';
    GRANT ALL PRIVILEGES ON spice_tides.* TO 'spice'@'localhost';

## 3. Configure .env
Copy the values from `env.additions` into `.env`, replacing existing keys, and change both passwords.

## 4. Install Sanctum, then copy this package in

    php artisan install:api        # answer "no" to running migrations

Copy `app/`, `config/` and `database/` over the project (overwrite `User.php` and `DatabaseSeeder.php`).

## 5. Migrate, seed, verify

    php artisan storage:link
    php artisan migrate --seed
    php artisan spice:db-check

Expected rows: users 1, islands 8, spice_cards 10, ship_cards 6, role_cards 4; the rest 0.

To auto-link existing models at seed time, put them in `storage/app/public/models/`
as `<island-slug>.glb` or `<spice_type>.glb` before seeding.
