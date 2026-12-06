# Changelog

## [2.0.1] - 2026-12-06

### Added

- **Custom rewards:**
  - Admins can create their own rewards: name, description, points, price, an image (JPG, PNG or WebP up to 2 MB), and optional starting stock.
  - Each company's rewards are only visible to that company; the shared catalogue stays visible to everyone.
  - Needs migration `2026_12_06_000003_add_company_id_to_products_table`.

- **Cloudflare Turnstile** on sign in, register and forgot password:
  - Tokens are verified server-side.
  - If Cloudflare is unreachable, the form is rejected rather than let through.
  - It's enabled by setting `TURNSTILE_SITE_KEY` and `TURNSTILE_SECRET_KEY`; leave them empty to disable it.

- **Forgot password:**
  - The sign-in page links to an emailed reset-link flow.
  - The response doesn't reveal whether an account exists.
  - Requests are rate limited to 3 per minute per email and 20 per hour per IP.
  - Reset tokens are single-use and expire after 60 minutes.

### Changed

- **PHP 8.4+ is now the minimum.** The locked dependencies (Symfony 8.2) already needed PHP 8.4.1, so `composer.json` and the docs now say so.

### Fixed

- **Register page layout:** the theme forced every `.row` on the auth pages to 100vh, which left huge gaps between fields, and floating labels were misplaced on grid columns. The theme also shifted the card up with `translateY(-50%)`, cutting off the top of tall forms.
- The auth-page background gradient repeated in bands on tall pages.
- **Profile menu:** "Logout" was centred and had no icon spacing, because a theme rule padded the form and only styled icons inside links. All items now share one aligned style; the menu header shows your avatar, the current page is highlighted, and "Log out" is red.

## [2.0.0] - 2026-12-06

The first tagged release. It upgrades the original 2023 hackathon build to Laravel 13, fixes a series of security issues, and redesigns the UI with gamification. See [UPGRADE.md](UPGRADE.md) for migration steps.

### Security

**Authorization and data integrity**

- **Points transfer:**
  - You could send negative or fractional points, which let a user drain a colleague's balance.
  - Transfers could exceed the wallet balance.
  - Transfers could go to users in **other companies**, or to yourself.
  - Fix: transfers are now validated and run inside a row-locked transaction.
- **Missing authorization:** any employee could create employees and departments and stock the reward store by calling the URLs directly. Fix: an `admin` gate now protects these routes.
- **Cross-tenant assignment:** employees could be assigned to another company's department. Fix: departments are validated against the admin's company.
- **Redeem race condition:** concurrent requests could redeem the same stock or overspend points. Fix: rows are now locked.
- **Unsafe defaults on employee creation:** new employees didn't get `level` or `points` set reliably, because those fields weren't mass-assignable. Fix: privileged columns are now set explicitly.

**Cross-site scripting and injection**

- **Stored XSS:** a malicious employee name was placed inside an inline `onclick` JavaScript handler on the Mentoring page. Fix: the values are now passed through escaped `data-*` attributes.
- **CSS injection:** the department colour wasn't validated. Fix: it must now be a `#rrggbb` hex value.

**Authentication and sessions**

- **Session fixation:** the session ID wasn't regenerated at login. Fix: it is now regenerated at login and on registration.
- **No rate limiting on login or registration.** Fix: both are throttled.
- **CSRF-able logout:** logout used `GET`. Fix: it is now `POST`, and the session is invalidated.

**Frontend dependencies and headers**

- **Outdated libraries:**
  - jQuery 3.4.1 had known XSS CVEs (CVE-2020-11022 and CVE-2020-11023).
  - Bootstrap was a 5.0 *beta*.
  - DataTables 1.10.20 was bundled but unused.
  - Popper and feather-icons loaded from unpkg without a pinned version.
  - Fix: jQuery is removed, and every library is now a pinned npm dependency bundled by Vite (`npm audit`: 0 vulnerabilities).
- **Security headers:** `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy` and `Permissions-Policy` are now sent, plus HSTS over HTTPS.
- **Seeder:** demo accounts with the password `password` are no longer created in production.

### Changed

- **Framework and tooling:**
  - Laravel 9 → **13**.
  - PHP 8.0 → **8.4+**.
  - PHPUnit 9 → **12**.
  - Vite 4 → **8**.
  - Bootstrap 5.0 beta → **5.3**.
  - ApexCharts 3 → **5**.
- Adopted the slim Laravel 11+ application structure: `bootstrap/app.php` replaces the HTTP and console kernels, the exception handler and the extra providers.
- Removed the unused Laravel Sanctum and its API route.
- Removed about 30 MB of unused vendored assets (Font Awesome, DataTables, fullcalendar, chartjs, treejs, blockui, idle-timer, an unused theme stylesheet and images) and all `.DS_Store` files.
- Fixed N+1 queries on the employees, departments, mentoring, bookings and points pages.
- Added indexes for company-scoped queries.

### Added

- **Landing page** at `/`, with features, the level ladder, how it works, an FAQ and a call to action. The app moved to `/dashboard`.
- **Profile page:**
  - Edit your name and email.
  - Upload or remove a profile picture, with a live preview. Uploads are limited to JPG, PNG and WebP up to 2 MB, and SVG is rejected.
  - Change your password. Your current password is required, and other devices are signed out.
- **Interactive sidebar:**
  - A profile card with level progress.
  - Live count badges.
  - An animated active indicator and hover effects.
  - A "points to give" call to action.
  - On desktop it collapses and remembers your choice; on mobile it's an overlay drawer with a backdrop (closes on Escape).
- **Gamification:**
  - Levels with XP progress.
  - A giving streak.
  - Six achievements.
  - Tier badges.
  - A highlighted "You" row and a "pts to climb" nudge on the leaderboard.
- **Real dashboard:** company stats, a 14-day recognition chart, top departments and a recent recognition feed. These replace the template's placeholder numbers.
- A test suite with 47 tests covering authentication, authorization, tenant isolation, points, redeem, bookings, profile and uploads, and gamification.

### Fixed

- The leaderboard crashed when a company had fewer than 3 employees.
- Pages crashed for employees without a department.
- My Points showed a division-by-zero percentage when all points were earned today.
- The progress bar on the redeem page never rendered (it was missing the `progress-bar` class) and could overflow past 100%.
- Avatar names weren't URL-encoded.
- The "Sent/Received" filter now keeps the selection when you change page.
- The sidebar was hidden on any screen narrower than 1350px, which includes most laptops. It now stays docked from 992px up.
- Removed the artificial 1-second loader on the sign-in page, and dead header links ("Settings", "Help", "Tasks").
