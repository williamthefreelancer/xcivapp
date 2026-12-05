# Super Ninety Four — WordPress landing

Single marketing landing page for [superninetyfour.com](https://superninetyfour.com). Custom theme: `wp-content/themes/super-ninety-four`.

Commerce (WooCommerce, SNF Payments, Stripe checkout, Nuxt/WooNuxt storefront) has been removed. The public site is the theme `front-page.php` one-pager only.

## Repo layout

| Path | Role |
|------|------|
| `wp-content/themes/super-ninety-four/` | Custom theme (landing + Vite assets) |
| `scripts/` | Local MySQL + PHP server helpers |
| `.github/workflows/` | DreamHost theme deploy |
| `docs/` | Historical SEO / schema notes (optional) |

WordPress core (`wp-admin/`, `wp-includes/`, root `wp-*.php`) stays at the document root for XAMPP.

Optional plugins kept locally: **SureContact** (newsletter CRM) and **WPvivid** (backups).

## Theme architecture

| Layer | Path | Role |
|-------|------|------|
| Services | `app/Services/` | Home content, newsletter, menus, SEO, FSE, performance |
| Support | `app/Support/` | Bootstrap + Vite asset loader |
| Views | `front-page.php`, `template-parts/` | Landing markup |
| Front-end | `resources/` → `dist/` | Vite + Tailwind |

Brand colors/fonts use existing `--snf-*` tokens.

### Front-end build

```powershell
cd wp-content\themes\super-ninety-four
npm ci
npm run build
```

This writes `dist/main.css` and `dist/main.js`. Deploy CI runs the same build before rsync. Local fallback: if `dist/` is missing, the theme still loads `assets/css` + `assets/js`.

### Composer

```powershell
cd wp-content\themes\super-ninety-four
composer install --no-dev
```

PSR-4 autoload for `SNF\` under `app/`. No Stripe PHP library.

## Prerequisites

- PHP 8.3+ with `mysqli` enabled
- MySQL 8.4 service (or XAMPP MySQL)
- Node 20+ (theme asset builds)

## Start the site

Prefer XAMPP Apache at [https://localhost/super-ninety-four/](https://localhost/super-ninety-four/) (matches `siteurl` / `home`).

Optional built-in PHP server:

```powershell
.\scripts\start-server.ps1
```

## Database (local)

| Setting  | Value        |
|----------|--------------|
| Host     | `127.0.0.1`  |
| Database | `wordpress`  |
| User     | `wpuser`     |
| Password | see `.mysql-local.json` / `wp-config.php` |

## Admin login

- URL: [https://localhost/super-ninety-four/wp-admin](https://localhost/super-ninety-four/wp-admin)
- User: `thesuperxcivapp`
- Password: `admin123!`

Change this password after first login. To reset locally: `php bin/reset-local-admin.php`.

## Home-only pages

The theme keeps a single static front page (`home`). One-shot cleanup:

```powershell
php wp-content\themes\super-ninety-four\bin\snf-home-only-pages.php
```

Admission CTAs point to [xcivsocial.com](https://xcivsocial.com). Newsletter signup stays on the landing page (`snf_newsletter_subscribe`).

## Deploy

GitHub Actions [`.github/workflows/deploy.yml`](.github/workflows/deploy.yml) builds the theme and rsyncs it to DreamHost. It deactivates/deletes commerce plugins on the host when WP-CLI is available.
