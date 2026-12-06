# Upgrading to RewardLah 2.0 (Laravel 9 → Laravel 13)

RewardLah 2.0 moves from **Laravel 9 to Laravel 13** and adopts the slim application structure introduced in Laravel 11. Your existing database is kept; you only need to run the new migrations.

> **Back up first:** take a backup of your database and your `.env` before upgrading.

## 1. Server requirements

| | Before | Now |
| --- | --- | --- |
| PHP | 8.0.2+ | **8.3+** |
| Laravel | 9.x | **13.x** |
| Node.js (build only) | 16+ | **20.19+ / 22.12+** |

## 2. Deploy steps

```bash
php artisan down

git fetch --tags && git checkout v2.0.0
composer install --no-dev --optimize-autoloader
npm ci && npm run build            # assets now come from Vite (public/build)

php artisan migrate --force        # adds the sessions/cache/jobs tables, indexes and users.avatar_path
php artisan storage:link           # once per server: serves uploaded profile pictures
php artisan optimize:clear
php artisan optimize

php artisan up
```

`public/build` is git-ignored. Make sure `npm run build` runs in your deploy pipeline, or upload the built assets.

## 3. `.env` changes

Your existing `.env` keeps working, but compare it with `.env.example` and update these keys:

| Old key | New key | Notes |
| --- | --- | --- |
| `CACHE_DRIVER` | `CACHE_STORE` | The old key is still read as a fallback. |
| `BROADCAST_DRIVER` | `BROADCAST_CONNECTION` | Unused by the app. |
| `MAIL_ENCRYPTION` | `MAIL_SCHEME` | Set to `smtps` for implicit TLS, otherwise `null`. |
| — | `APP_TIMEZONE` | Defaults to `Asia/Kuala_Lumpur` (same as before). |
| — | `SESSION_SECURE_COOKIE=true` | **Recommended in production (HTTPS).** |
| `PUSHER_*`, `VITE_PUSHER_*` | — | Removed, since nothing used them. |
| — | `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | *(2.0.1)* Cloudflare Turnstile keys. Leave them empty to disable Turnstile. **Recommended in production.** |

If you switch to the new defaults (`SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`), the tables they need are created by the new migration. Existing `file`/`sync` settings continue to work.

> **Note:** all active sessions are invalidated if you change `SESSION_DRIVER`. Users simply sign in again.

## 4. New migrations

| Migration | What it does |
| --- | --- |
| `2026_12_06_000000_add_laravel_13_framework_tables` | Creates `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches` and `password_reset_tokens`, only where they're missing. The old `password_resets` table is left untouched; drop it manually if you like. |
| `2026_12_06_000001_add_indexes_for_company_scoped_queries` | Adds indexes for company-scoped lookups on `users`, `transactions`, `departments`, `purchases`, `redeems` and `bookings`. |
| `2026_12_06_000002_add_avatar_path_to_users_table` | Adds a nullable `users.avatar_path` column for profile pictures. |
| `2026_12_06_000003_add_company_id_to_products_table` | *(2.0.1)* Adds a nullable, indexed `products.company_id`. Existing products stay in the shared catalogue. |

No existing columns are changed and no data is modified.

Profile pictures are stored on the `public` disk (`storage/app/public/avatars`). Back up that folder together with your database.

## 5. Behaviour changes

- **The dashboard moved from `/` to `/dashboard`.** `/` is now the public landing page. Route names are unchanged (`dashboard.index`), and signing in still takes you straight to the dashboard.
- **Logout is now a `POST`** (`POST /logout`, CSRF-protected). Any bookmark or link to `GET /logout` now returns `405 Method Not Allowed`.
- **Admin routes are enforced server-side.** Departments, employees and the reward store need `level = 1`. Before, they were only hidden from the menu.
- **Points validation is stricter.**
  - Points must be whole numbers ≥ 1.
  - You can't send more than your wallet holds.
  - Recipients must be in the same company and can't be yourself.
- **Mentor bookings:** the start must be in the future, and any overlapping booking for the same mentor is rejected (the old overlap check missed most clashes).
- **Reward stock is per company,** not per admin. A purchase adds to the company's existing stock row for that product.
- **Rate limits:**
  - Login: 5 attempts per minute per email+IP.
  - Registration: 10 per hour per IP.
  - Send points, redeem and book: 30 per minute per user.
- **Passwords** are hashed by the `User` model's `hashed` cast. In production, new passwords must have mixed case and numbers, and must not appear in known breaches.
- **Sanctum and `routes/api.php` were removed.** The only API route was the unused default `/api/user`. The `personal_access_tokens` table is kept but no longer used.

## 6. What moved where (for developers)

| Laravel 9 | Laravel 13 |
| --- | --- |
| `app/Http/Kernel.php`, `app/Http/Middleware/*` | `bootstrap/app.php` (`withMiddleware`) |
| `app/Console/Kernel.php` | `routes/console.php` |
| `app/Exceptions/Handler.php` | `bootstrap/app.php` (`withExceptions`) |
| `RouteServiceProvider`, `AuthServiceProvider`, … | `AppServiceProvider` (rate limiters, `admin` gate) |
| `config/app.php` `providers` array | `bootstrap/providers.php` |
| `$casts` / `$fillable` properties | `casts()` method / `#[Fillable]` attribute |
| Vendored `public/assets/plugins/*` + unpkg CDN | npm packages bundled by Vite (`resources/js`, `resources/css`) |

## Rolling back

```bash
git checkout <previous-commit>
composer install
php artisan migrate:rollback --step=2   # only if you must; the new tables are harmless
```
