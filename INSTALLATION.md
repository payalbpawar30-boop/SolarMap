# SolarMap — Installation Guide

This project ships as Laravel **application source code** (controllers, models,
migrations, seeders, Blade views, routes, CSS/JS, and a raw SQL file). Laravel's
core framework (`vendor/`) is pulled in via Composer — it is not bundled in this
package, so a one-time `composer install` is required before first run.

---

## Option A — Local Setup with XAMPP / Laragon (Windows/macOS/Linux)

### 1. Prerequisites
- PHP 8.3+ (with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo` extensions enabled)
- Composer (https://getcomposer.org)
- MySQL (bundled with XAMPP/Laragon) or standalone MySQL 8
- Node.js is **not required** (frontend uses CDN Bootstrap/Chart.js, no build step)

### 2. Get the code into a Laravel skeleton
Because only the application files are provided, create a fresh Laravel 12
skeleton and drop these files in, OR simply run `composer install` inside this
folder — since `composer.json` already declares `laravel/framework: ^12.0`,
Composer will download the full framework into `vendor/`.

```bash
cd solarmap
composer install
```

If `composer install` complains about missing `bootstrap/cache` or `storage`
folders (they're excluded from this package to keep it lightweight), create them:

```bash
mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

### 3. Environment configuration
```bash
cp .env.example .env
php artisan key:generate
```
Edit `.env` and set your MySQL credentials:
```
DB_DATABASE=solarmap
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Create the database
In phpMyAdmin / HeidiSQL / MySQL CLI:
```sql
CREATE DATABASE solarmap CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Run migrations & seeders
```bash
php artisan migrate --seed
```
This creates all tables (users, cities, installers, calculations) and seeds:
- 10 Indian cities with average sunlight hours
- 15 sample installers
- 1 admin account + 1 demo user account

**Alternative:** import `database/solarmap.sql` directly via phpMyAdmin if you
prefer raw SQL over Artisan migrations (note: passwords in the raw SQL file are
placeholders — run the seeder instead for correct bcrypt hashes).

### 6. Configure mail (for the "Email Report" feature)
Set SMTP credentials in `.env` (Mailtrap, Gmail SMTP, or any provider):
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@solarmap.test"
```
Without SMTP configured, the app still works — only the "email report" action
will fail silently (logged, not shown to the user as an error) for the calculator
result page, and will show a normal error for the manual "send report" form.

### 7. Serve the application
```bash
php artisan serve
```
Visit **http://localhost:8000**

Or, for XAMPP/Laragon: point the vhost's document root to the `public/` folder
and browse to your configured local domain (e.g. `http://solarmap.test`).

### 8. Login
- Admin: `admin@solarmap.test` / `Admin@123` → redirects to `/admin/dashboard`
- Demo user: `demo@solarmap.test` / `Demo@123`

---

## Option B — Deploy to AWS (EC2 + RDS, high level)

1. **Launch an EC2 instance** (Ubuntu 22.04/24.04), install PHP 8.3, Nginx/Apache,
   Composer, and the PHP MySQL extension.
2. **Create an RDS MySQL instance**, note its endpoint, and create a `solarmap`
   database.
3. **Upload the project** (git clone or `scp`) to `/var/www/solarmap`.
4. `composer install --optimize-autoloader --no-dev`
5. Configure `.env` with the RDS endpoint as `DB_HOST`, and set `APP_ENV=production`,
   `APP_DEBUG=false`.
6. `php artisan key:generate`
7. `php artisan migrate --seed --force`
8. Point Nginx/Apache's document root to `solarmap/public`, enable `mod_rewrite`
   (Apache) or configure the standard Laravel Nginx server block.
9. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
10. Attach an SSL certificate (ACM + ALB, or Let's Encrypt via Certbot) and point
    your domain's DNS at the instance/load balancer.
11. For production email delivery, use Amazon SES and set the `MAIL_*` variables
    accordingly.

---

## Useful Artisan Commands
```bash
php artisan migrate:fresh --seed   # Reset DB and reseed
php artisan route:list             # View all routes
php artisan tinker                 # Interactive shell to test models
```

## Troubleshooting
- **"Class not found" errors** → run `composer dump-autoload`
- **419 Page Expired on forms** → clear cookies, ensure `APP_URL` matches the
  browser URL, and confirm `SESSION_DRIVER` works with your storage permissions
- **Blank white page** → set `APP_DEBUG=true` temporarily and check
  `storage/logs/laravel.log`
- **Emails not sending** → verify SMTP credentials; check `storage/logs/laravel.log`
  for the underlying transport error
