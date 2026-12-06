<p align="center"><img src="public/img/logo.png" alt="RewardLah" height="56"></p>

<p align="center">
Employee recognition, points and rewards, with levels, streaks and achievements to keep it fun.<br>
Built with <b>Laravel 13</b> · PHP 8.3+ · Bootstrap 5.3 · Vite.
</p>

<p align="center">
<a href="https://github.com/adisnabawi/rewardlah/actions/workflows/tests.yml"><img src="https://github.com/adisnabawi/rewardlah/actions/workflows/tests.yml/badge.svg" alt="Tests"></a>
<a href="https://github.com/adisnabawi/rewardlah/actions/workflows/lint.yml"><img src="https://github.com/adisnabawi/rewardlah/actions/workflows/lint.yml/badge.svg" alt="Lint"></a>
</p>

---

## Screenshots

**Landing page** (features, levels and FAQ)

![Landing page](docs/screenshots/landing.png)

| Employee dashboard | Admin dashboard |
| --- | --- |
| ![Employee dashboard with level, XP and achievements](docs/screenshots/dashboard-employee.png) | ![Admin dashboard with company engagement](docs/screenshots/dashboard-admin.png) |

| Leaderboard | My points |
| --- | --- |
| ![Leaderboard podium with tiers](docs/screenshots/leaderboard.png) | ![My points with level card and streak](docs/screenshots/my-points.png) |

| Send points | Reward & redeem |
| --- | --- |
| ![Send points dialog](docs/screenshots/send-points.png) | ![Rewards with progress to redeem](docs/screenshots/redeem.png) |

| Mentoring | Reward store (admin) |
| --- | --- |
| ![Mentor cards with tiers](docs/screenshots/mentoring.png) | ![Reward store](docs/screenshots/reward-store.png) |

| Profile & picture upload | Employees (admin) |
| --- | --- |
| ![Profile with avatar upload](docs/screenshots/profile.png) | ![Employees](docs/screenshots/employees.png) |

| Sign in | Register | Forgot password |
| --- | --- | --- |
| ![Sign in](docs/screenshots/login.png) | ![Register company](docs/screenshots/register.png) | ![Forgot password](docs/screenshots/forgot-password.png) |

| Mobile | Mobile menu |
| --- | --- |
| <img src="docs/screenshots/mobile-dashboard.png" alt="Mobile dashboard" width="220"> | <img src="docs/screenshots/mobile-menu.png" alt="Mobile menu drawer" width="220"> |

## Features

- **Recognition:** send points from your wallet to colleagues, with a short message.
- **Gamification**
  - **Levels:** Rookie → Bronze → Silver → Gold → Platinum → Legend, based on lifetime XP. Redeeming rewards never lowers your level.
  - **Giving streak:** consecutive days on which you recognised someone.
  - **Achievements:** *First Thanks*, *Generous Spirit*, *Appreciated*, *On the Podium*, *Treat Yourself* and *Lifelong Learner*.
  - **Leaderboard:** a top-3 podium, tier badges and a "pts to climb" nudge.
- **Rewards:** admins stock rewards, and employees redeem them with points, with a progress bar towards each one.
- **Mentoring:** book sessions with top performers; overlapping bookings are blocked.
- **Company admin:** manage departments and employees, and see engagement stats.
- **Bot protection:** [Cloudflare Turnstile](https://developers.cloudflare.com/turnstile/) on sign in, register and forgot password, verified server-side. If Cloudflare can't be reached, the form is rejected rather than let through.
- **Password reset:** a "Forgot password?" link sends an emailed reset link. The response is the same whether or not the account exists, and requests are rate limited.
- **Profile:** update your name and email, upload a profile picture (JPG, PNG or WebP, up to 2 MB), and change your password.
- **Interactive menu:** the sidebar includes a profile card with level progress and live badges (rewards you can redeem now, upcoming bookings). It collapses on desktop (the choice is remembered) and becomes an overlay drawer on mobile.
- **Landing page:** a public page at `/` with features, the level ladder, how it works, and an FAQ. The app itself lives at `/dashboard`.

Logic for levels, streaks and achievements is in [`app/Support/Gamification.php`](app/Support/Gamification.php). It's derived from existing data, so no extra tables are needed.

## Requirements

- PHP **8.3+** with `pdo_mysql` (or `pdo_sqlite`), `mbstring`, `intl`
- Composer 2
- Node.js 20.19+ / 22.12+ (for Vite 8)
- MySQL 8 / MariaDB 10.6+ (or SQLite for local development)

## Getting started

```bash
git clone git@github.com:adisnabawi/rewardlah.git && cd rewardlah
composer install
cp .env.example .env        # then set DB_* values
php artisan key:generate
php artisan migrate --seed  # seeds a demo company
php artisan storage:link    # serves uploaded profile pictures
# Password-reset emails use MAIL_* settings (MAIL_MAILER=log writes them to storage/logs locally)
npm install && npm run build
php artisan serve
```

Demo accounts created by the seeder (local only; the seeder refuses to run in production). The password for both is `password`.

| Role | Email |
| --- | --- |
| Company admin | `admin@rewardlah.my` |
| Employee | `adis@rewardlah.my` |

For frontend hot reload, run `npm run dev` alongside `php artisan serve`.

## Cloudflare Turnstile

Turnstile is **off until you set keys**:

1. Create a widget in the Cloudflare dashboard under **Turnstile**, and add your domain (plus `localhost` if you want it locally).
2. Set the keys in `.env`:

   ```dotenv
   TURNSTILE_SITE_KEY=your-site-key
   TURNSTILE_SECRET_KEY=your-secret-key
   ```

3. Run `php artisan config:clear` (or `php artisan optimize` in production).

For local testing you can use Cloudflare's always-pass test keys, listed in `.env.example`.

## Testing

```bash
composer test          # or: php artisan test
./vendor/bin/pint      # code style
```

GitHub Actions runs the tests on PHP 8.4 and 8.5 (`.github/workflows/tests.yml`) and checks code style with `pint --test` (`.github/workflows/lint.yml`) on every push to `main` and every pull request.

The suite runs on in-memory SQLite and covers:
- authentication
- authorization
- multi-tenant isolation
- points, redeem and booking rules
- gamification

## Upgrading from the Laravel 9 version

See **[UPGRADE.md](UPGRADE.md)** for the step-by-step migration (PHP 8.3, new `.env` keys, new migrations, and behaviour changes).

## Security

See [CHANGELOG.md](CHANGELOG.md#security) for the issues fixed in 2.0.0.

To report a vulnerability, please contact the maintainer privately rather than opening a public issue.

## License

MIT
