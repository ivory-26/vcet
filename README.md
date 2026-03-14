# VCET Web Platform

Welcome to the VCET (Vidyavardhini's College of Engineering and Technology) web application repository. This project is a modern, high-performance web platform built with **Laravel 12**, **Inertia.js v2**, **React 19**, and **Tailwind CSS v4**.

It prioritizes a premium user experience with rich UI components using **Shadcn UI**, **Radix UI**, **Motion** (Motion for React), and **GSAP**.

## Technologies

### Backend
- **PHP 8.4**
- **Laravel 12**
- **Laravel Fortify** (Authentication)
- **Laravel Wayfinder** (Type-safe routing actions)
- **SQLite** / **MySQL** (Database)

### Frontend
- **React 19**
- **Inertia.js v2** (Server-driven SPA routing)
- **Tailwind CSS v4**
- **Shadcn UI** & **Radix UI** (Accessible components)
- **Motion / GSAP** (Animations)
- **Vite** (Bundler)

## Prerequisites

Before you begin, ensure you have the following installed:
- [PHP](https://www.php.net/) >= 8.2 (8.4 recommended)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) >= 20.x
- [NPM](https://www.npmjs.com/) or [Yarn](https://yarnpkg.com/)
- Git

## Getting Started (How to Use)

Follow these steps to set up the project locally.

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd vcet
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install Node dependencies:**
   ```bash
   npm install
   ```

4. **Environment Setup:**
   Duplicate the `.env.example` file and rename it to `.env`.
   ```bash
   cp .env.example .env
   ```
   Generate the application key:
   ```bash
   php artisan key:generate
   ```

### 5. Database Setup

The project supports both **SQLite** (default for local dev) and **MySQL/TiDB** (used in production).

#### Local MySQL Setup
1. Create a database named `vcet` on your local MySQL server.
2. Update your `.env` file with your local credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=vcet
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```
3. Run migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```

#### Remote (TiDB Cloud) Setup
For production on **Render**, we use **TiDB Cloud Serverless**.
1. Create a `vcet` database on TiDB Cloud.
2. Set the following Environment Variables in your Render Dashboard:
   - `DB_CONNECTION=mysql`
   - `DB_HOST=gateway01.ap-southeast-1.prod.aws.tidbcloud.com` (or your TiDB host)
   - `DB_PORT=4000` (TiDB uses port 4000)
   - `DB_DATABASE=vcet`
   - `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt` (Required for SSL)
   - `RUN_MIGRATIONS=true` (Triggers auto-migration via entrypoint)

#### Migrations & Seeding
To reset your database and seed the default admin account:
```bash
php artisan migrate:fresh --seed
```

6. **Run the Development Server:**
   You can easily run everything concurrently (PHP server, frontend Vite, queue workers) using Composer:
   ```bash
   composer run dev
   ```
   *Alternatively, run these in separate terminal tabs:*
   ```bash
   php artisan serve
   npm run dev
   ```

   The application will be accessible at `http://localhost:8000`.

## How to Contribute

We welcome contributions! To ensure high code quality and consistency across the codebase, please follow these guidelines carefully.

Before contributing, please review our **[Repository Engineering & Collaboration Rules](ENGINEERING_RULES.md)** to understand our strict branching, API stability, security, and code quality requirements.

### Development Workflow

1. **Create a branch:**
   Create a new branch for your feature or bugfix from `main` or `develop`.
   ```bash
   git checkout -b feature/your-feature-name
   ```

2. **Backend Development:**
   - Adhere to **Laravel 12** conventions. Note that middleware is registered declaratively in `bootstrap/app.php`, not in `app/Http/Kernel.php`.
   - Use Eloquent models and relationships (`Model::query()`) instead of raw DB queries.
   - Write clear PHPDoc blocks and always use explicit return type declarations for methods.
   - Format your code! Run **Laravel Pint** before committing to fix formatting issues automatically:
     ```bash
     vendor/bin/pint
     ```

3. **Frontend Development:**
   - Add new page components in `resources/js/pages/`.
   - Prefer reusing components found in `resources/js/components/` over creating new ones.
   - For backend routes, remember that **Wayfinder** generates TypeScript functions for Laravel routes. Import from `@/actions/` or `@/routes/` to keep your frontend forms and API requests strictly typed!
   - Ensure the UI matches our premium aesthetic, incorporating dynamic animations where appropriate.
   - Format and lint your code:
     ```bash
     npm run lint
     npm run format
     ```

4. **Writing Tests:**
   - Every change must be programmatically tested.
   - We use **PHPUnit** for backend testing. (If you write new tests, use PHPUnit, not Pest).
   - Create new tests using Artisan:
     ```bash
     php artisan make:test Feature/YourFeatureTest --phpunit
     ```
   - Run tests to ensure everything functions properly before committing:
     ```bash
     php artisan test --compact
     ```

5. **Submitting Changes:**
   Commit your changes with clear, descriptive messages, push to your branch, and create a Pull Request outlining your changes.

## Application Architecture Overview

- **`bootstrap/`**: The `app.php` file configures middleware, exception handling, and routing. `providers.php` registers custom service providers.
- **`app/`**: Contains core Laravel backend logic—Controllers, Models, Policies.
- **`resources/js/`**: The React/Inertia Frontend application.
  - **`pages/`**: View components natively loaded by Inertia server-side routing (e.g., via `Inertia::render()`).
  - **`components/`**: Reusable parts of the UI (buttons, forms, layout elements).
  - **`layouts/`**: Page layout wrappers.
- **`routes/web.php`**: Primary entrypoint for registering Laravel routing.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
