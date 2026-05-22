# SPECANCIENS IAP Deployment Guide

This document explains exactly how to deploy the Industry Awareness Portal (IAP) onto your Hostinger KVM 4 VPS running an Apache/Nginx environment.

## Prerequisites
- A Hostinger KVM 4 VPS with root access.
- PHP 8.2+ installed along with necessary extensions (`pdo`, `mbstring`, `xml`, `curl`, `json`, `mysql`).
- Composer installed globally (or available locally).
- MySQL/MariaDB database server.
- Node.js & NPM (Optional, but recommended if you ever need to rebuild assets. The assets are already compiled in this repository).

## 1. Uploading the Code
1. Clone this repository or upload the codebase directly to your web directory on the VPS (e.g., `/var/www/iap`).
2. Set proper permissions for the storage and cache directories:
   ```bash
   sudo chown -R www-data:www-data /var/www/iap/storage /var/www/iap/bootstrap/cache
   sudo chmod -R 775 /var/www/iap/storage /var/www/iap/bootstrap/cache
   ```

## 2. Environment Setup
1. Copy the `.env.example` file to `.env`:
   ```bash
   cp .env.example .env
   ```
2. Open `.env` and configure your production database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_database_user
   DB_PASSWORD=your_database_password
   ```
3. Update the `APP_URL` to your production domain:
   ```env
   APP_URL=https://iap.specanciens.com
   ```
4. Generate the application key:
   ```bash
   php artisan key:generate
   ```

## 3. Database Migration & Seeding
Run the migrations to create all necessary tables and seed the database with the initial Admin user and default roadmaps:
```bash
php artisan migrate:fresh --seed
```
*Note: The default admin user is `admin@specanciens.com` with the password `password`. Please change this password immediately after logging in.*

## 4. Web Server Configuration (Apache)
Since you might be using Apache, the application includes an `.htaccess` file in the root directory. However, for maximum security and performance, it is recommended to point your web server's Document Root directly to the `/public` folder of the Laravel app.

**Example Apache Virtual Host Configuration:**
```apache
<VirtualHost *:80>
    ServerName iap.specanciens.com
    DocumentRoot /var/www/iap/public

    <Directory /var/www/iap/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/iap_error.log
    CustomLog ${APACHE_LOG_DIR}/iap_access.log combined
</VirtualHost>
```
If you *must* run it from a subfolder or cannot change the document root, the root `index.php` and `.htaccess` provided in this codebase will route traffic to the `public/` directory automatically.

## 5. Compiling Frontend Assets (Vite)
The production assets are already pre-compiled in this codebase via `npm run build` and are located in `public/build/`.
If you make changes to any Blade templates, CSS, or JS in the future, you will need to recompile them:
```bash
npm install
npm run build
```

## 6. Automating the AI "Brain" (Cron Job)
The AI system automatically generates industry trends, long-form deep dive articles, and roadmap suggestions every Monday at 8:00 AM.
To enable this, you must add Laravel's task scheduler to the VPS's cron tab.

1. Open the crontab on your VPS:
   ```bash
   crontab -e
   ```
2. Add the following line to the file (be sure to replace `/var/www/iap` with the actual path to your project):
   ```bash
   * * * * * cd /var/www/iap && php artisan schedule:run >> /dev/null 2>&1
   ```
This cron job will run every minute, checking if it is time to execute the `app:generate-weekly-trends` task (or any other scheduled tasks).

---
**Deployment is complete!** You can now access the portal at your domain.
