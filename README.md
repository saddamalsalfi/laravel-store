# laravel-store

`laravel-store` is an open-source, modern e-commerce application built on Laravel. It is
a modified derivative of [Bagisto](https://github.com/bagisto/bagisto), with its
application structure and routes adapted to integrate with Laravel conventions
and libraries. It provides a storefront and an administration area for managing
the catalog, customers, sales and shop settings.

This guide is for developers setting up a new local instance.

## Brand Identity & Default Assets

Default brand logos are included under `public/` and can be overridden anytime from the channel settings in the admin panel:

- Light logo: `public/Laravel-Store-Logo.svg`
- Dark logo: `public/Laravel-Store-Logo-Dark.svg`
- Icon / Favicon: `public/Laravel-Store-Icon.svg`

Brand colors (also exposed as CSS custom properties in `resources/{admin,shop,installer}/assets/css/app.css`):

- **Laravel Coral:** `#F04B3A` (`--brand-coral`)
- **Midnight Navy:** `#17253A` (`--brand-navy`)
- **Slate Gray:** `#5E6C80` (`--brand-slate`)

## Project adaptations

The current implementation includes:

- Laravel's application bootstrap and explicitly registered service providers,
  with application modules under the `App` namespace and migrations under
  `database/migrations`.
- Storefront, administration, checkout, customer and API route files under
  `routes`, including localized storefront routes.
- Laravel 13, PHP `^8.4`, Composer-managed PHP libraries and a Vite-based
  frontend build.
- Compatibility aliases for selected Bagisto commands, view events and Blade
  directives.
- Catalog, inventory, customer, order, marketing and CMS modules, plus
  integrations such as PayPal and social login that require configuration.

These describe the current codebase, not a feature-by-feature comparison with a
specific Bagisto release. The upstream version used as the original baseline has
not been established.

## Requirements

- PHP `^8.4`, Composer and the PHP extensions checked by the
  [installer](app/Installer/Helpers/ServerRequirements.php), including a PDO
  MySQL driver for the interactive installer.
- MySQL and a **new, empty database dedicated to this installation**. The
  interactive installer currently offers MySQL as its database connection.
- Node.js and npm for the frontend assets. The locked Vite version requires
  Node.js `^20.19.0 || >=22.12.0`; see [package-lock.json](package-lock.json).
- Write access to `storage` and `bootstrap/cache`.

PHP and package constraints are declared in [composer.json](composer.json);
resolved PHP and frontend packages are recorded in [composer.lock](composer.lock)
and [package-lock.json](package-lock.json). These are declared requirements,
not a statement of tested production configurations.

## Local setup

Run these commands from the project root. This procedure is intended for a new
local installation, not an existing store.

> **Warning:** `laravel-store:install` runs `db:wipe` and `migrate:fresh` against the
> configured database, removing its existing tables and data. Never point it at
> a database containing data you need to keep. The web installer's migration
> step also runs `migrate:fresh`. Back up existing data and use a separate empty
> database instead.

1. Copy the example environment file without replacing an existing `.env`:

   ```sh
   php -r "file_exists('.env') || copy('.env.example', '.env');"
   ```

2. Create the dedicated MySQL database and edit `.env` with its connection
   details (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`,
   `DB_USERNAME`, and `DB_PASSWORD`). Set `APP_URL` to the local application
   URL, for example `http://127.0.0.1:8000`. Keep `.env` and its secrets out of
   version control. The example defaults to SQLite, but the interactive
   installer prompts for MySQL.

3. Install dependencies and build the frontend:

   ```sh
   composer install
   npm ci
   npm run build
   ```

4. After confirming that `.env` points to the disposable, empty database, run
   the interactive installer:

   ```sh
   php artisan laravel-store:install
   ```

   Follow the prompts for the application, database, locales, currency, and
   administrator. Choose a unique, strong administrator password rather than
   accepting the example default. The command displays the entered credentials
   in the terminal; protect terminal output. It generates an application key,
   recreates and seeds the database, and creates the public storage link.

5. Start the development services:

   ```sh
   composer run dev
   ```

   Visit `http://127.0.0.1:8000` for the storefront and
   `http://127.0.0.1:8000/admin` for the admin login. The admin path defaults to
   `admin` and can be changed with `APP_ADMIN_URL`.

The local setup above has not been rehearsed from an empty database. In
particular, [storefront route registration](routes/shop_store-front-routes.php)
queries the `locales` table; if an Artisan or Composer command fails because
that table is missing, inspect the error and the installation flow before
proceeding. Do not retry the installer against an existing store.

## Upgrading an existing installation

Back up the database, uploaded files and application key before deployment,
then verify the upgrade in a separate staging environment. Use PHP 8.4 or newer
within the declared Composer constraint and install the locked dependencies.
Do not run `laravel-store:install` on an existing store.

Laravel 13 requires unique URLs for served local disks. The `private` disk now
uses `/private-storage`; previously generated signed private-disk URLs should be
regenerated. The existing storefront test requires initialized shop data; an
empty SQLite test database is not sufficient to exercise the storefront.

## Configuration and operation

The tracked [.env.example](.env.example) lists the environment settings. Its
defaults use database-backed sessions, cache and queues, so those tables and a
working database connection are needed. Mail defaults to the log transport;
configure a real mailer before relying on outbound email. External services,
including payment, social login and search integrations, require their own
configuration before use.

`composer run dev` starts the PHP development server, a queue listener and Vite.
For a deployed instance, use an appropriate web server pointed at `public`,
keep the queue worker running, and arrange Laravel's scheduler to invoke
`php artisan schedule:run` every minute. Scheduled commands are registered by
application service providers. Set production-specific configuration and
`APP_DEBUG=false`; do not use the development server as a production service.

Laravel's health route is `/up`. Application logging defaults to the `stack`
channel in `.env.example`; check the configured log destination when diagnosing
startup failures. Back up the database, uploaded files in `storage/app`, and
the application key using your deployment's backup process. Test restoration
before relying on a backup; no project-specific restore procedure is verified
here.

## Tests

```sh
composer test
```

The test configuration in [phpunit.xml](phpunit.xml) specifies an in-memory
SQLite database and array-backed session and cache. A successful test run does
not by itself verify the MySQL installer or production deployment.

## License

This project is distributed under the [MIT License](LICENSE), including the
copyright notice for its upstream project,
[Bagisto](https://github.com/bagisto/bagisto). Third-party dependencies and
assets may have their own licenses and notices.
