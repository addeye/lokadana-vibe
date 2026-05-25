# LokaDana — Agent Guide

## Project

Household financial tracker (Laravel 13 + PHP 8.3+). Fresh scaffold — no custom code yet. All domain logic lives in `.agents/prd.md` (PRD) and `.agents/design.md` (UI tokens). Read those before writing any feature code.

## Commands

```bash
# Full setup (composer install + .env + key + migrate + npm + build)
composer setup

# Dev server with queue, logs, and Vite in parallel
composer dev

# Run tests (clears config first)
composer test

# Run a single test file
php artisan test --filter=TestName

# Code style
./vendor/bin/pint

# Migrate
php artisan migrate

# Create migration
php artisan make:migration create_xxx_table
```

## Architecture & Conventions

- **Frontend**: TailwindCSS v4 (`@import 'tailwindcss'` in `resources/css/app.css` — no `tailwind.config.js`). Vite with `laravel-vite-plugin`. Font: `Instrument Sans` (via `@fonts` directive).
- **Styling**: Flat dark theme. Color tokens defined in `.agents/design.md`. Follow those exactly — override Tailwind defaults with `bg-[#161614]` etc.
- **JS**: Vanilla ES6 + Axios. Vite entry: `resources/js/app.js`.
- **Database**: MySQL in `.env`, SQLite `:memory:` in tests (configured in `phpunit.xml`). Session/queue/cache all use `database` driver.
- **Auth**: No user accounts. Anonymous session-based identity (`token_identifier` in `wallets` table).
- **Validation**: CSRF, rate limit (3 req/s), description max 100 chars, XSS sanitization (HTMLPurifier).
- **Testing**: PHPUnit (unit + feature suites). `Tests\TestCase` extends `Illuminate\Foundation\Testing\TestCase`. Tests require migrated schema.
- **CS Fixer**: `laravel/pint` (run via `./vendor/bin/pint`).
- **Editor**: 4-space indent, LF line endings (`.editorconfig`).

## Key Directories

| Path | Purpose |
|---|---|
| `app/Models/` | Eloquent models |
| `app/Http/Controllers/` | Controllers |
| `routes/web.php` | Web routes |
| `resources/views/` | Blade templates |
| `resources/js/` | JS entrypoint |
| `resources/css/` | CSS entrypoint |
| `database/migrations/` | DB migrations |
| `.agents/prd.md` | Product spec |
| `.agents/design.md` | UI tokens & layout rules |
| `.agents/task_instruction.md` | Task tracking protocol |

## Gotchas

- Run `php artisan config:clear` before tests (automated via `composer test`).
- Vite dev server must be running for hot reload. Build output goes to `public/build/`.
- `database/database.sqlite` file exists from scaffold — used only if `DB_CONNECTION=sqlite`.
- After adding/editing JS or CSS, `npm run build` for production output.
- Session table migration exists by default (`0001_01_01_000001_create_cache_table.php` covers sessions too).
- Task tracker uses `.agents/tasklist.md` — update after each sub-task with `- [x] ✅` prefix and audit log.
