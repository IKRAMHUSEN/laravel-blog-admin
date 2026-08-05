# Laravel Blog Admin

A blog application built with Laravel, Livewire, Fortify,Flux UI and Tailwind CSS. The public site displays published posts, while authenticated users can manage posts, categories, tags, profile settings, and two-factor authentication.

## Requirements

- PHP 8.3 or newer
- Composer 2
- Node.js and npm (Node.js 22 is used by the CI workflow)
- MySQL
- phpMyAdmin or another MySQL administration tool

The application uses Laravel 13, Livewire 4, and Vite.

## Installation

Clone the repository and enter the project directory:

```bash
git clone <repository-url>
cd laravel-blog-admin
```

Install the PHP and frontend dependencies, then create the environment file:

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
```

## Database setup

Create a new MySQL database using phpMyAdmin. For example:

```text
Database name: laravel_blog_admin
```

Open the `.env` file and configure the MySQL connection:

```dotenv
APP_NAME="Laravel Blog Admin"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_blog_admin
DB_USERNAME=root
DB_PASSWORD=
```

Update `DB_USERNAME` and `DB_PASSWORD` if your local MySQL installation uses different credentials.

Run the migrations and seed the demo user:

```bash
php artisan migrate --seed
```

Create the public storage link so uploaded post thumbnails can be displayed:

```bash
php artisan storage:link
```

The database seeder creates this local account:

```text
Email:    test@example.com
Password: password
```

Change or remove this account before deploying the application.

## Mail configuration

The default configuration uses log mail, so emails are written to the Laravel log instead of being delivered:

```dotenv
MAIL_MAILER=log
```

Configure an SMTP mail provider in `.env` if the application needs to send registration, password reset, verification, or post-published emails.

## Running the application

For development, run Laravel and Vite in separate terminals.

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

Alternatively, start the web server, queue listener, log viewer, and Vite together:

```bash
composer run dev
```

Build frontend assets with:

```bash
npm run build
```

## Main routes

| URL | Purpose |
| --- | --- |
| `/` | Welcome page |
| `/blog` | Published blog posts |
| `/blog/{slug}` | Individual published post |
| `/register` | User registration |
| `/login` | User login |
| `/dashboard` | Authenticated dashboard |
| `/admin/posts` | Post management |
| `/admin/categories` | Category management |
| `/admin/tags` | Tag management |
| `/settings/profile` | Profile settings |
| `/settings/security` | Password and two-factor settings |

The admin routes require authentication.

## Testing and code quality

Run the test suite:

```bash
php artisan test
```

Check formatting without changing files:

```bash
composer lint:check
```

Format PHP files with Laravel Pint:

```bash
composer lint
```

Run the complete local quality check:

```bash
composer test
```

## Useful maintenance commands

```bash
php artisan route:list
php artisan migrate:fresh --seed
php artisan optimize:clear
php artisan storage:link
```

`migrate:fresh --seed` deletes all existing database tables, so use it only when resetting a local database.

## Project structure

```text
app/                         Application models, mail, actions, and providers
database/migrations/         Database schema
database/seeders/            Demo data
resources/views/             Blade and Livewire views
resources/css/                Tailwind styles
resources/js/                JavaScript entrypoint
routes/                      Web and settings routes
tests/                       Feature and unit tests
```
