# Lost and Found — Universitas Internasional Batam

Starter implementation for Laravel + MySQL + Bootstrap 5.

## Included
- Public home page and report form (no student login)
- Report types: `LOST` (barang hilang) and `FOUND` (barang ditemukan)
- Required reporter data: full name, NPM, WhatsApp
- Required report data: photo, description, campus location
- Public report list/detail without exposing reporter contact details
- Admin-only session login and report management
- Statuses: `OPENED` and `RESOLVED`
- Automatic expiry: OPENED after 3 days from creation; RESOLVED after 2 days from resolution
- Activity history retained separately from deleted report records

## Requirements
- PHP 8.2+
- Composer
- Laravel 11 or 12
- MySQL
- Node.js/npm (only if compiling your own frontend assets; Bootstrap CDN is used in these views)

## Install into an existing Laravel project
1. Create a Laravel project if needed:
   ```bash
   composer create-project laravel/laravel lost-and-found
   cd lost-and-found
   ```
2. Copy the contents of this package into the Laravel project, preserving paths.
3. Configure `.env`:
   ```env
   APP_NAME="Lost and Found UIB"
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=lost_and_found
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Create the database `lost_and_found` in phpMyAdmin.
5. Generate app key if this is a new project:
   ```bash
   php artisan key:generate
   ```
6. Set the application timezone to `Asia/Jakarta` in `config/app.php` (`'timezone' => 'Asia/Jakarta'`).
7. Run migrations and seed the first admin:
   ```bash
   php artisan migrate --seed
   ```
7. Set admin credentials in `.env` before seeding:
   ```env
   ADMIN_NAME="Super Admin"
   ADMIN_EMAIL=admin@uibi.ac.id
   ADMIN_PASSWORD="ChangeThisPassword123!"
   ```
   Change the password immediately after first setup. Do not commit `.env`.
8. Create the public storage symlink:
   ```bash
   php artisan storage:link
   ```
9. Start the app:
   ```bash
   php artisan serve
   ```

## Automatic deletion scheduler
The app schedules `reports:purge-expired` every minute (Asia/Jakarta) in `routes/console.php`, so expired reports are removed shortly after the 2-day or 3-day deadline.

For local development, run:
```bash
php artisan schedule:work
```

For production, configure the server cron to run every minute:
```cron
* * * * * cd /path/to/lost-and-found && php artisan schedule:run >> /dev/null 2>&1
```

The command checks expiry timestamps on every scheduler execution, so deletion happens within approximately one minute after the expiry time when the scheduler is running.

## Main routes
- `/` — public home
- `/lapor` — create report
- `/laporan` — public report listing
- `/laporan/{report}` — public report detail (does not show NPM/WhatsApp)
- `/admin/login` — admin login
- `/admin` — admin dashboard
- `/admin/laporan` — manage reports

## Notes
- This is a starter code package, not a complete Laravel installation. Copy it into a Laravel project.
- Public pages never expose NPM or WhatsApp. Admins can see contact details.
- Photo uploads are stored on the public disk. Do not upload identity documents or sensitive images.
- Add CAPTCHA / rate limiting / email or WhatsApp verification before exposing the form publicly at scale.
- For production, enforce HTTPS and use a strong admin password.


## Mobile responsive update
This package includes a responsive public navigation bar and a mobile dashboard navigation:
- On desktop, the admin menu stays as a fixed-width left sidebar.
- On phones, the sidebar is replaced by a Bootstrap offcanvas hamburger menu.
- Admin report lists switch from wide tables to stacked cards on small screens.
- Dashboard summary cards, forms, public report cards, and page spacing adapt to smaller screens.
