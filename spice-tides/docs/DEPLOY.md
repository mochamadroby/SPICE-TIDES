# Deploy ke Ubuntu 24.04 (Nginx, PHP 8.3, MySQL, Vite)

Ganti `domainkamu.com`, `USERNAME`, dan semua password. Arahkan DNS domain ke IP server dulu.

## 1. Paket

    sudo apt update
    sudo apt install -y nginx mysql-server git unzip composer nodejs npm php8.3-fpm php8.3-cli php8.3-mysql php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip php8.3-bcmath

## 2. Database (`sudo mysql`)

    CREATE DATABASE spice_tides CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    CREATE USER 'spice'@'localhost' IDENTIFIED BY 'PASSWORD_DB';
    GRANT ALL PRIVILEGES ON spice_tides.* TO 'spice'@'localhost';

## 3. Kode

    sudo mkdir -p /var/www/spice-tides && sudo chown $USER:www-data /var/www/spice-tides
    git clone https://github.com/USERNAME/spice-tides.git /var/www/spice-tides
    cd /var/www/spice-tides
    composer install --no-dev --optimize-autoloader
    cp .env.example .env
    php artisan key:generate
    nano .env

Isi `.env`:

    APP_ENV=production
    APP_DEBUG=false
    APP_URL=https://domainkamu.com
    DB_CONNECTION=mysql
    DB_DATABASE=spice_tides
    DB_USERNAME=spice
    DB_PASSWORD=PASSWORD_DB
    DB_COLLATION=utf8mb4_unicode_ci
    FILESYSTEM_DISK=public
    SPICE_ADMIN_EMAIL=admin@domainkamu.com
    SPICE_ADMIN_PASSWORD=PASSWORD_ADMIN_YANG_KUAT

## 4. Build

    php artisan migrate --force --seed
    npm ci && npm run build
    php artisan storage:link
    sudo chown -R $USER:www-data storage bootstrap/cache
    sudo chmod -R ug+rwX storage bootstrap/cache
    sudo find storage bootstrap/cache -type d -exec chmod g+s {} +
    php artisan optimize && php artisan view:cache

## 5. Nginx, upload, dan HTTPS

    sudo cp docs/nginx.conf /etc/nginx/sites-available/spice-tides
    sudo nano /etc/nginx/sites-available/spice-tides
    sudo ln -s /etc/nginx/sites-available/spice-tides /etc/nginx/sites-enabled/
    printf "upload_max_filesize=25M\npost_max_size=40M\n" | sudo tee /etc/php/8.3/fpm/conf.d/99-spice.ini
    sudo nginx -t && sudo systemctl reload nginx && sudo systemctl restart php8.3-fpm
    sudo apt install -y certbot python3-certbot-nginx
    sudo certbot --nginx -d domainkamu.com

## Update berikutnya

    git pull
    composer install --no-dev --optimize-autoloader
    npm ci && npm run build
    php artisan migrate --force
    php artisan optimize && php artisan view:cache

File upload (`.glb`, gambar, APK) tidak ikut Git. Upload lewat halaman admin atau salin `storage/app/public` dengan `scp`.
