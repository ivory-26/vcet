# VCET Backend Platform

This repository contains the Laravel backend for the Vidyavardhini's College of Engineering and Technology web platform.

The app focuses on API endpoints, admin/content management, file serving, authentication, and database-driven website content. There is no implemented React frontend in this repository; the existing Blade and frontend scaffolding is only a lightweight backend integration surface.

## What this backend currently handles

- Authentication and two-factor auth via Laravel Fortify
- Profile, password, and account settings routes
- Admission enquiries and admission content
- Notices with PDF serving, preview, activation, deactivation, restore, and scheduling
- Events with image and attachment serving
- Placements and placement year statistics
- Hero slides, galleries, testimonials, news ticker, and achievements
- Academic page content and file serving
- Dynamic page content management
- Placement partners
- Departments and faculty
- SSS report uploads, NAAC score uploads, and best-practice uploads

## Tech stack

- PHP 8.4
- Laravel 12
- Laravel Fortify
- Laravel Wayfinder
- MySQL or TiDB

## Prerequisites

- PHP 8.2 or newer
- Composer
- Git
- MySQL or TiDB

## Easiest local setup

The simplest local setup is MySQL.

1. Install dependencies:

```bash
composer install
```

2. Copy the environment file:

```bash
cp .env.example .env
```

3. Set the database driver to SQLite in `.env`:

```env
DB_CONNECTION=sqlite
```

4. Make sure the SQLite file exists:

```bash
type nul > database\database.sqlite
```

5. Generate the app key and run migrations with seed data:

```bash
php artisan key:generate
php artisan migrate --seed
```

6. Start the backend:

```bash
php artisan serve
```

If you prefer, you can also use the repo's Composer helper:

```bash
composer run setup
```

That script installs PHP and Node dependencies, copies `.env` if needed, generates the app key, runs migrations, and builds assets.

## Manual setup guide

Use this if you want to install and start each part yourself.

1. Clone the repository and enter the project directory.

```bash
git clone <repository-url>
cd vcet
```

2. Install PHP dependencies.

```bash
composer install
```

3. Create your local environment file.

```bash
cp .env.example .env
```

4. Pick your database.

For the easiest local setup, use MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vcet
DB_USERNAME=root
DB_PASSWORD=your_password
```

Make sure you create the `vcet` database in MySQL before running migrations.

5. Generate the app key.

```bash
php artisan key:generate
```

6. Run migrations and seed the starter data.

```bash
php artisan migrate --seed
```

7. Start the backend server.

```bash
php artisan serve
```

8. Open the app in your browser.

```text
http://127.0.0.1:8000
```

## MySQL / TiDB setup

If you want to use TiDB instead of local MySQL, update your `.env` before running migrations:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vcet
DB_USERNAME=root
DB_PASSWORD=your_password
```

For TiDB Cloud, keep `DB_CONNECTION=mysql`, use your TiDB host and port, and set `MYSQL_ATTR_SSL_CA` if your environment requires SSL verification.

## Seeded admin account

The default seeder creates a local admin user:

- Email: `admin@vcet.edu.in`
- Password: `password`

It also seeds admission content, about page content, and research page content.

## Useful routes

### Auth and settings

- `GET /auth/csrf-token`
- `POST /auth/login`
- `GET /auth/me`
- `POST /auth/logout`
- `GET /settings/profile`
- `PATCH /settings/profile`
- `DELETE /settings/profile`
- `GET /settings/password`
- `PUT /settings/password`
- `GET /settings/two-factor`

### Public content

- `GET /notices`
- `GET /events`
- `GET /placements`
- `GET /placement-year-stats`
- `GET /hero-slides`
- `GET /galleries`
- `GET /testimonials`
- `GET /news-ticker`
- `GET /achievements`
- `GET /pages/academics`
- `GET /pages/{slug}`
- `GET /departments`
- `GET /faculty`
- `GET /placement-partners`
- `GET /sss-report-uploads`
- `GET /naac-score-uploads`
- `GET /best-practice-uploads`

### Admin content management

- Admissions and admission items
- Notices, events, placements, and placement year stats
- Hero slides, galleries, testimonials, news ticker, and achievements
- Academic content and dynamic pages
- Placement partners, departments, and faculty
- SSS, NAAC, and best-practice uploads

## Project structure

- `app/` - controllers, models, actions, requests, and providers
- `bootstrap/` - application bootstrap and middleware configuration
- `config/` - Laravel configuration
- `database/` - migrations, factories, and seeders
- `public/` - Laravel public entrypoint
- `routes/` - web, API, console, and settings routes
- `storage/` - logs and uploaded files

## Verifying the backend

Run the available checks before committing changes:

```bash
vendor/bin/pint
php artisan test --compact
```

## Notes

- The root route returns a JSON backend status response.
- `resources/views/app.blade.php` is currently a minimal integration placeholder.
- `routes/api.php` is the main content API surface for the application.

## License

This project is open-sourced software licensed under the MIT license.
