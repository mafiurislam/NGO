# GitHub & Hostinger Deployment Guide

This project is pre-configured for **GitHub + Hostinger** deployment with **PHP 8.2 / 8.3** and **SQLite**.

## 1. Push Project to GitHub
Run these commands in the project folder:

```bash
git init
git add .
git commit -m "Initial NGO website commit"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git
git push -u origin main
```

> `.gitignore` is already configured to exclude `vendor/`, `.env`, and local log/cache files while preserving `.gitkeep` in `storage/` and `bootstrap/cache/`.

## 2. Hostinger Setup (hPanel)
1. **Select PHP Version:** Go to **Advanced -> PHP Configuration** and select **PHP 8.2** or **PHP 8.3** (make sure `pdo_sqlite`, `sqlite3`, `openssl`, `mbstring`, `gd`, `fileinfo` extensions are enabled — all are standard on Hostinger PHP 8.2/8.3).
2. **Connect Git Repository:** Go to **Advanced -> Git**, enter your GitHub repository URL (`main` branch), and deploy to `public_html`.
   - Note: A root `.htaccess` is included so the site works cleanly even if Hostinger points your domain to `public_html` instead of `public_html/public`. It also protects `.env`, `database/`, and `storage/framework/`.
3. **Run Deployment Commands via Hostinger SSH:**
   ```bash
   cd ~/domains/yourdomain.com/public_html
   composer install --no-dev --optimize-autoloader
   php artisan key:generate --force
   php artisan migrate --seed --force
   php artisan storage:link
   php artisan optimize:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
4. **Update `.env` on Hostinger:**
   - Set `APP_URL=https://yourdomain.com`
   - Leave `DB_CONNECTION=sqlite` (and leave `DB_DATABASE` unset so it automatically resolves to `database/database.sqlite` regardless of Apache `cwd`).
   - Add `RAZORPAY_KEY_ID` and `RAZORPAY_KEY_SECRET` once your Razorpay account is approved.
5. **Folder Permissions (if needed):**
   ```bash
   chmod -R 775 storage bootstrap/cache database
   ```

## 3. Default Admin Login
- **URL:** `https://yourdomain.com/admin/login`
- **Username:** `admin12345`
- **Password:** `admin123` (Change immediately after first login from **Website Settings & Account**).
