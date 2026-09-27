# Culinary Knives Inventory

Inventory management for a culinary knife shop. Store managers sign in to track products and categories, see pricing and margins at a glance, and export the catalog. It's built with plain PHP 8 and MySQL: no framework and no runtime dependencies.

![Dashboard](docs/screenshots/dashboard.png)

<table>
  <tr>
    <td><img src="docs/screenshots/products.png" alt="Product list with search, filters and sorting"></td>
    <td><img src="docs/screenshots/product-dark.png" alt="Product details in dark mode"></td>
  </tr>
  <tr>
    <td><img src="docs/screenshots/categories.png" alt="Categories"></td>
    <td><img src="docs/screenshots/sign-in.png" alt="Sign-in page"></td>
  </tr>
</table>

## Features

- **Dashboard** with live inventory totals that refresh every 10 seconds without reloading the page. It also shows a value-by-category chart, products priced below cost, and recent additions.
- **Products:** search by name, code, material or ID; filter by category; sort any column; paginated results; CSV export of whatever is currently filtered.
- **Product pages** with profit, margin and markup, plus a warning when a product sells below cost.
- **Categories** with aisle locations, product counts and total value. The app won't delete a category that still has products.
- **Forms** that check every field, keep what you typed when something's wrong, and preview the margin as you enter prices.
- **Accounts:** manager sign-in and a change-password page.
- **Dark mode**, a mobile layout, keyboard shortcuts (<kbd>/</kbd> jumps to search), and accessible markup.

## Quick start (Docker)

You need [Docker Desktop](https://www.docker.com/products/docker-desktop/).

```bash
docker compose up --build
```

Open **http://localhost:8080** and sign in with:

| Email | Password |
|---|---|
| `demo@culinaryknives.com` | `sharpknives` |

The database starts with a sample catalog of 24 products in 9 categories. To start over with a fresh database, run `docker compose down -v`.

## Running without Docker

Requirements: PHP 8.2+ with `pdo_mysql` and `mbstring`, and MySQL 8.

```bash
mysql -u root -p -e "CREATE DATABASE knives"
mysql -u root -p knives < database/schema.sql
mysql -u root -p knives < database/seed.sql      # optional sample data + demo account

cp .env.example .env                                # then fill in your database details
php -S localhost:8000 -t public public/index.php
```

### Deploying to Apache / shared hosting (e.g. NJIT AFS)

1. Upload `src/`, `templates/` and `public/`, and point the web root at `public/`. If you can't change the web root, upload the contents of `public/` into your web folder and keep `src/` and `templates/` one level above it.
2. Create a `.env` in the project root with your database credentials (see `.env.example`). It is never committed.
3. **Existing IT-202 database?** Run `database/migrations/001_upgrade_original_database.sql` once. Existing manager passwords keep working and are upgraded to bcrypt the next time each manager signs in.

`public/.htaccess` handles clean URLs (`mod_rewrite`). If the site lives in a sub-folder and links come out wrong, set `APP_BASE_PATH`.

## Tests

```bash
composer install
vendor/bin/phpunit                  # unit tests + integration tests against MySQL
vendor/bin/phpstan analyse          # static analysis (level 6)
bash tests/e2e/smoke.sh http://localhost:8080   # 49 end-to-end checks against a running site
```

Integration tests rebuild a separate `knives_test` database from `database/schema.sql` and run each test in a rolled-back transaction. Point them at your server with `TEST_DB_HOST`, `TEST_DB_PORT`, `TEST_DB_USER` and `TEST_DB_PASSWORD`. They are skipped if no database is reachable.

GitHub Actions runs everything on each push:
- The syntax check, PHPStan, and PHPUnit against a real MySQL 8.4.
- A dependency audit.
- The Docker stack, followed by the end-to-end script against it.

## Security

- **SQL:** every query uses prepared statements. Sort columns come from a fixed whitelist.
- **Output:** every value in a page is HTML-escaped. A strict Content-Security-Policy allows only the site's own scripts and styles.
- **Forms:** every form carries a CSRF token, and sign-out requires POST.
- **Passwords:** hashed with `password_hash()` (bcrypt). Legacy SHA-256 hashes are upgraded at sign-in. Repeated failed sign-ins are rate-limited per account and per IP.
- **Sessions:** HttpOnly, SameSite cookies, with the session ID renewed at sign-in.
- **Routing:** only registered routes run, which replaces the old `index.php?content=<file>` include.
- **Configuration:** credentials live in environment variables or an uncommitted `.env`, never in code.

## Project structure

```
public/            Web root: front controller, .htaccess, CSS/JS/icons
src/               Application code (namespace App\)
  Controllers/     One class per area: auth, dashboard, products, categories, account
  Repositories/    All SQL lives here
  Forms/           Input validation
  Http/            Request, Response, Router, error pages
templates/         PHP views (layouts, pages, partials)
database/          schema.sql, seed.sql, migrations/
tests/             PHPUnit unit + integration tests, e2e/smoke.sh
```

## Credits

Built by **Steven Vernikov** for IT-202 (Internet Applications) at NJIT. Started as the Spring 2025 course project and rebuilt in 2026 with a new design, security hardening, tests and Docker. Icons are from [Lucide](https://lucide.dev) (ISC licence).
