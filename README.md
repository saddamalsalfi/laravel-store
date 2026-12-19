<div align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="./Laravel-Store-Logo-Dark.svg" />
    <source media="(prefers-color-scheme: light)" srcset="./Laravel-Store-Logo.svg" />
    <img src="./Laravel-Store-Logo.svg" alt="Laravel Store" width="320" />
  </picture>

  <p align="center">
    <strong>Open-source, bilingual (EN / AR RTL) e-commerce platform built on Laravel 13.</strong>
  </p>

  <p align="center">
    <a href="https://laravel.com"><img src="https://img.shields.io/badge/Laravel-13.x-F04B3A?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13" /></a>
    <a href="https://www.php.net"><img src="https://img.shields.io/badge/PHP-%5E8.4-17253A?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.4+" /></a>
    <a href="https://vite.dev"><img src="https://img.shields.io/badge/Vite-8.x-5E6C80?style=for-the-badge&logo=vite&logoColor=white" alt="Vite 8" /></a>
    <a href="https://tailwindcss.com"><img src="https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4" /></a>
    <a href="https://pestphp.com"><img src="https://img.shields.io/badge/Pest-4.x-F04B3A?style=for-the-badge&logo=php&logoColor=white" alt="Pest 4" /></a>
    <a href="./LICENSE"><img src="https://img.shields.io/badge/License-MIT-17253A?style=for-the-badge" alt="MIT License" /></a>
  </p>

  <p align="center">
    <img src="https://img.shields.io/badge/Languages-English%20%7C%20العربية%20(RTL)-5E6C80?style=flat-square" alt="Bilingual EN/AR RTL" />
    <img src="https://img.shields.io/badge/Database-MySQL%20%7C%20SQLite-17253A?style=flat-square" alt="Database MySQL/SQLite" />
    <img src="https://img.shields.io/badge/Assets-Prebuilt%20in%20public%2Fbuild-F04B3A?style=flat-square" alt="Prebuilt Assets" />
  </p>

  <p align="center">
    <a href="#-features">Features</a> •
    <a href="#-brand-identity--assets">Brand Identity</a> •
    <a href="#-requirements">Requirements</a> •
    <a href="#-installation">Installation</a> •
    <a href="#-artisan-commands">Commands</a> •
    <a href="#-deployment">Deployment</a> •
    <a href="#-testing">Testing</a> •
    <a href="#-license">License</a>
  </p>
</div>

---

## 📖 Overview

**laravel-store** is a modern, open-source e-commerce application built on **Laravel 13** and **PHP 8.4**. It is a streamlined, Laravel-native derivative of [Bagisto](https://github.com/bagisto/bagisto), reorganized around standard Laravel application conventions (`app/`, `database/migrations/`, `routes/`, `config/`), with a full storefront, administration panel, interactive CLI/web installer, and built-in English & Arabic (RTL) support.

> **Shared Hosting Friendly:** Pre-compiled frontend assets under `public/build/` are intentionally tracked in Git so you can deploy directly to hosting environments where Node.js / `npm` is restricted.

---

## ✨ Features

| Category | Capabilities |
| :--- | :--- |
| **Storefront** | Responsive catalog browsing, product search, filtering, cart, mini-cart, coupon codes, one-page checkout, customer accounts, wishlists, reviews & product comparison |
| **Admin Panel** | Full back-office dashboard for products, categories, attributes, families, inventory sources, orders, invoices, shipments, refunds, customers, roles & permissions |
| **Localization & RTL** | Native multi-locale and RTL/LTR support (English & Arabic included out of the box), localized storefront routes, multi-currency & exchange rates |
| **Marketing & SEO** | Cart & catalog price rules, CMS pages, email campaigns & templates, URL rewrites, search synonyms, XML sitemap generation (`spatie/laravel-sitemap`) |
| **Payments & Auth** | Cash on Delivery, Money Transfer, PayPal integration (`paypal/paypal-checkout-sdk`), Sanctum API auth, and Social Login (`laravel/socialite`) |
| **Performance & Security** | Full-page response caching (`spatie/laravel-responsecache`), LiteSpeed cache support, SVG sanitization, HTML purification, and hardened HTTP security headers |
| **Data Transfer & Exports** | Bulk import/export workflows for products, customers & tax rates (CSV, XLS, XLSX, XML), PDF invoices (`dompdf` / `mpdf`), and Arabic PDF shaping (`ar-php`) |
| **Interactive Installer** | Guided CLI (`php artisan laravel-store:install`) and web installer with automatic requirement checks, migrations, seeding, and storage linking |

---

## 🎨 Brand Identity & Assets

Default brand assets are included both at the repository root (for documentation/GitHub) and in `public/` (for the running application). Developers can override the storefront logo and favicon at any time from **Admin → Settings → Channels**.

### Logos & Icons

| Variant | Preview | Root Path | Public Runtime Path |
| :--- | :---: | :--- | :--- |
| **Light Logo** | <img src="./Laravel-Store-Logo.svg" alt="Light Logo" height="36" /> | `./Laravel-Store-Logo.svg` (`./Laravel-Store-Logo.png`) | `public/Laravel-Store-Logo.svg` |
| **Dark Logo** | <img src="./Laravel-Store-Logo-Dark.svg" alt="Dark Logo" height="36" /> | `./Laravel-Store-Logo-Dark.svg` (`./Laravel-Store-Logo-Dark.png`) | `public/Laravel-Store-Logo-Dark.svg` |
| **Icon / Favicon** | <img src="./Laravel-Store-Icon.svg" alt="Icon" height="36" /> | `./Laravel-Store-Icon.svg` (`./Laravel-Store-Icon.png`) | `public/Laravel-Store-Icon.svg` |

### Color Palette

CSS custom properties are exposed in `resources/{admin,shop,installer}/assets/css/app.css`:

| Name | Hex | CSS Variable | Usage |
| :--- | :---: | :--- | :--- |
| **Laravel Coral** | `#F04B3A` | `--brand-coral` | Primary accent, CTAs, sale prices, active highlights |
| **Midnight Navy** | `#17253A` | `--brand-navy` | Headings, dark surfaces, footer background |
| **Slate Gray** | `#5E6C80` | `--brand-slate` | Secondary text, borders, muted labels |

---

## 🧰 Tech Stack

- **Backend:** PHP `^8.4`, Laravel `^13.0`, Sanctum, Socialite, Concord, L5-Repository
- **Frontend:** Vite `^8.4`, Tailwind CSS `^4.3`, Axios, Blade & Vue components
- **Database:** MySQL (recommended for installer/production) or SQLite (supported for testing/lightweight local dev)
- **Caching & Queues:** Database, Redis (`predis/predis`), Spatie ResponseCache, LiteSpeed Cache
- **Testing & Quality:** Pest `^4.4`, Laravel Pint, Laravel Pail, Collision
- **Optional Integrations:** Elasticsearch `^9.3`, OpenAI PHP, Pusher, PayPal SDK

---

## 📋 Requirements

- **PHP** `^8.4` with the extensions checked by [`app/Installer/Helpers/ServerRequirements.php`](app/Installer/Helpers/ServerRequirements.php) (including `pdo_mysql` for the interactive installer)
- **Composer** 2.x
- **MySQL** 8.0+ (with a **new, empty database** for fresh installation)
- **Node.js** `^20.19.0 || >=22.12.0` & **npm** *(only needed when modifying/rebuilding frontend assets)*
- Write permissions on `storage/` and `bootstrap/cache/`

---

## 🚀 Installation

> **⚠️ Warning:** `php artisan laravel-store:install` runs `db:wipe` and `migrate:fresh` against the configured database, removing all existing tables and data. **Never** run it on a database containing data you need to keep. Always back up first or use a fresh empty database.

### 1. Clone the repository

```sh
git clone https://github.com/saddamalsalfi/laravel-store.git
cd laravel-store
```

### 2. Configure environment

```sh
php -r "file_exists('.env') || copy('.env.example', '.env');"
```

Update `.env` with your database and site configuration (always quote values containing spaces):

```env
APP_NAME="Laravel Store"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_empty_database
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

### 3. Install dependencies

```sh
composer install
npm ci && npm run build   # Optional if using the tracked public/build assets
```

### 4. Run the interactive installer

```sh
php artisan laravel-store:install
```

Follow the prompts to configure the application, database, locales, currency, and administrator account. Choose a strong, unique password for your admin user.

### 5. Start local development

```sh
composer run dev
```

This runs the Laravel dev server, queue listener, and Vite dev server concurrently:
- **Storefront:** `http://127.0.0.1:8000`
- **Admin Panel:** `http://127.0.0.1:8000/admin` *(customizable via `APP_ADMIN_URL`)*
- **Health Check:** `http://127.0.0.1:8000/up`

---

## ⚡ Artisan Commands

| Command | Description |
| :--- | :--- |
| `php artisan laravel-store:install` | Interactive installation wizard (key generation, migrations, seeders, storage link) |
| `php artisan laravel-store:version` | Display the installed Laravel Store version |
| `php artisan laravel-store:translations:check` | Validate translation files across locales |
| `php artisan storage:link` | Create/repair the `public/storage` symlink |
| `php artisan view:clear` | Clear compiled Blade templates |
| `php artisan config:clear` | Clear cached configuration |

---

## 🌐 Deployment

- Point your web server's document root to `public/`.
- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Ensure `public/storage` is linked (`php artisan storage:link`).
- Run a persistent queue worker (`php artisan queue:work`) and schedule cron to run `php artisan schedule:run` every minute.
- Configure a real mail driver (`MAIL_MAILER`) before relying on outbound emails.
- Back up `.env` (especially `APP_KEY`), the database, and `storage/app/public/` regularly.
- On shared hosting without Node.js/npm, rely on the prebuilt `public/build/` assets already included in the repository.

### Dynamic Footer Links & Logos

- Footer CMS links automatically resolve relative to the active host, protocol, port, and locale.
- Channel logo/favicon URLs automatically verify file existence on disk before rendering; if missing or unset, the store gracefully falls back to `public/Laravel-Store-Logo.svg`, `public/Laravel-Store-Logo-Dark.svg`, and `public/Laravel-Store-Icon.svg`.

---

## 🧪 Testing

Run the test suite with Pest:

```sh
composer test
```

The test configuration in [`phpunit.xml`](phpunit.xml) uses an in-memory SQLite database with array-backed session and cache drivers.

---

## 📁 Project Structure

```text
laravel-store/
├── app/                   # Modular application code (Admin, Shop, Catalog, Sales, Core, Theme, Installer, ...)
├── config/                # Laravel & laravel-store-vite configuration
├── database/              # Migrations, factories & generic seeders
├── lang/                  # Bilingual translations (en / ar) for admin, shop & installer
├── public/                # Web root, prebuilt Vite assets (public/build), default SVG/PNG logos
├── resources/             # Blade views, theme assets, CSS variables & fonts
├── routes/                # Storefront, admin, checkout, customer & API routes
├── tests/                 # Pest feature & unit tests
├── Laravel-Store-*.{svg,png}  # Default brand logos & icons for repository/docs
└── README.md
```

---

## 📄 License

This project is open-source software licensed under the [MIT License](LICENSE), including the copyright notice for its upstream project, [Bagisto](https://github.com/bagisto/bagisto). Third-party packages and assets remain subject to their respective licenses.