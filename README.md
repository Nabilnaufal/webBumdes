<p align="center">
  <img src="./public/images/desa-marindal-2-seal.png" alt="Desa Marindal 2 Official Seal" width="260">
</p>

<h1 align="center">BUMDes Marindal 2</h1>

<p align="center">
  Village-owned enterprise portal and local MSME directory for Desa Marindal 2.
</p>

<p align="center">
  <img alt="Laravel" src="https://img.shields.io/badge/Backend-Laravel_12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white">
  <img alt="Tailwind CSS" src="https://img.shields.io/badge/Style-Tailwind_CSS_3-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white">
  <img alt="Alpine.js" src="https://img.shields.io/badge/Interactivity-Alpine.js-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=white">
  <img alt="Vite" src="https://img.shields.io/badge/Build-Vite_7-646CFF?style=for-the-badge&logo=vite&logoColor=white">
  <img alt="Database" src="https://img.shields.io/badge/Database-MySQL_%7C_SQLite-4479A1?style=for-the-badge&logo=mysql&logoColor=white">
</p>

## Overview

BUMDes Marindal 2 is a web portal for a village-owned enterprise (*Badan Usaha Milik Desa*) and the small businesses around it. It gives the village a public catalog for BUMDes products and a directory of local MSMEs (*UMKM*), while administrators manage all content from a role-based dashboard.

The public site covers the home page, the MSME directory, product pages, the BUMDes catalog, and the village agenda. Every managed record is created and updated from the admin panel.

## Features

- Public home page with village and BUMDes information.
- MSME directory with detail pages and per-business product listings.
- BUMDes product catalog with search by name, category, or description and pagination.
- Agenda page for village events.
- Page-view tracking for public pages.
- Site settings for the village name, email, address, and description.
- Image upload service for business and product media.
- Role-based admin area for `admin` and `superadmin` users.
- CRUD for MSMEs, products, BUMDes products, agendas, and users.
- Seeded demo data for MSMEs, products, and agendas.

## Roles

| Role | Capabilities |
| --- | --- |
| Public visitor | Browse the home page, MSME directory, BUMDes products, and agenda. |
| Admin | Manage MSMEs, products, BUMDes products, and agendas. |
| Superadmin | Everything an admin can do, plus user management and site settings. |

## Tech Stack

| Layer | Technology | Purpose |
| --- | --- | --- |
| Framework | [Laravel 12](https://laravel.com/) | Routing, authentication, validation, and Blade views |
| Language | [PHP 8.2+](https://www.php.net/) | Application runtime |
| Styling | [Tailwind CSS 3](https://tailwindcss.com/) | UI styling |
| Interactivity | [Alpine.js](https://alpinejs.dev/) | Lightweight client-side behavior |
| Build | [Vite 7](https://vite.dev/) | Asset bundling |
| Database | MySQL or SQLite | Data storage |

## Project Structure

```text
.
|-- app/
|   |-- Http/Controllers/
|   |   |-- Admin/             # Dashboard, MSME, product, agenda, user, settings
|   |   |-- Auth/              # Authentication and password reset
|   |   `-- Public/            # Home, MSME directory, agenda
|   |-- Http/Middleware/       # Role guard and page-view tracking
|   |-- Models/                # Umkm, Product, BumdesProduct, Agenda, PageView, Setting, User
|   `-- Services/ImageService.php
|-- database/
|   |-- migrations/
|   `-- seeders/               # Demo MSMEs, products, and agendas
|-- resources/views/           # Public and admin Blade templates
|-- routes/web.php             # Public and admin routes
|-- public/assets/             # CSS and JavaScript
`-- README.md
```

## Requirements

- PHP 8.2+ with the `pdo_mysql` or `pdo_sqlite`, `mbstring`, `openssl`, and `fileinfo` extensions.
- [Composer](https://getcomposer.org/).
- [Node.js 20+](https://nodejs.org/) and npm.
- MySQL 8+ or SQLite for local development.

## Installation

```bash
git clone https://github.com/Nabilnaufal/webBumdes.git
cd webBumdes
composer install
cp .env.example .env
php artisan key:generate
```

Set the database connection in `.env`, then run:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

The application is available at `http://localhost:8000`.

## Environment Variables

| Variable | Description |
| --- | --- |
| `APP_NAME` | Application name |
| `APP_URL` | Public base URL |
| `APP_TIMEZONE` | Application timezone |
| `DB_CONNECTION` | `mysql` or `sqlite` |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Database connection settings |
| `SESSION_DRIVER`, `QUEUE_CONNECTION`, `CACHE_STORE` | Session, queue, and cache drivers |
| `MAIL_MAILER` and related mail variables | Mail delivery settings |

## Demo Accounts

`php artisan migrate --seed` creates the following local development accounts. Both use the password `password`.

| Role | Email |
| --- | --- |
| Superadmin | `superadmin@desamarindal2.id` |
| Admin | `admin@desamarindal2.id` |

The seeder also creates demo MSMEs, BUMDes products, and agenda entries. Change these credentials before deploying.

## Useful Commands

| Command | Description |
| --- | --- |
| `php artisan serve` | Start the local development server |
| `php artisan migrate --seed` | Create tables and load demo data |
| `php artisan migrate:fresh --seed` | Reset the database and reload demo data |
| `npm run dev` | Start the Vite development server |
| `npm run build` | Build production assets |
| `php artisan test` | Run the test suite |

## Notes

- Public product searches only return BUMDes products with the `Tampil` status.
- Public page views are recorded for reporting, not for user tracking.
- Keep `.env`, uploaded files, and storage artifacts out of version control.
- Run `php artisan storage:link` if uploaded images must be served from the `public/storage` path.
