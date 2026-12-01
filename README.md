# Super Ninety Four — WordPress

Local WordPress site backed by MySQL 8.4. Custom theme: `wp-content/themes/super-ninety-four`.

## Repo layout

| Path | Role |
|------|------|
| `wp-content/themes/super-ninety-four/` | Custom theme (app code + Vite front-end) |
| `frontend/` | Nuxt 3 + Tailwind **headless** public front (marketing, shop, member, club) |
| `wp-content/plugins/snf-payments/` | Stripe / Woo payments plugin |
| `docs/seo/` | Technical SEO / AEO / ads playbooks |
| `docs/schema/` | JSON-LD reference templates |
| `scripts/` | Local MySQL + PHP server helpers |
| `.github/workflows/` | DreamHost theme deploy |

WordPress core (`wp-admin/`, `wp-includes/`, root `wp-*.php`) stays at the document root for XAMPP.

## Theme architecture (MVC-style)

WordPress stays the CMS/runtime. The custom theme is organized as:

| Layer | Path | Role |
|-------|------|------|
| Controllers | `app/Controllers/` | Thin request orchestration |
| Models | `app/Models/` | CPT helpers |
| Services | `app/Services/` | Domain logic (Stripe, media, Woo, etc.) |
| Support | `app/Support/` | Bootstrap + Vite asset loader |
| Views | `page-templates/`, `template-parts/` | PHP templates |
| Front-end | `resources/` → `dist/` | Vite + Tailwind + Vue (shadcn-vue) islands |
| WP Admin | **SNF Club** menu | Events / Circles / Videos & Audio dashboards + critical settings |

Brand colors/fonts stay the existing `--snf-*` tokens (Tailwind maps the same palette).

WP Admin → **SNF Club** covers CPT dashboards, taxonomy shortcuts, media/live-room settings, Mapbox, page health, permalink flush, and Global Styles reset. Dashboard links also appear under Events, Circles, and Videos & Audio.

### Front-end build

```powershell
cd wp-content\themes\super-ninety-four
npm ci
npm run build
```

This writes `dist/main.css` and `dist/main.js`. Deploy CI runs the same build before rsync. Local fallback: if `dist/` is missing, the theme still loads `assets/css` + `assets/js`.

### WooNuxt storefront (`frontend/`)

Nuxt 4 + [WooNuxt](https://github.com/scottyzen/woonuxt) is the **canonical public UI**. The child layer keeps the full Super Ninety Four theme surface (marketing home, auth, events, reciprocal, member `/app`, Club `/club`, funnel). `woonuxt_base/` supplies GraphQL commerce; theme REST `snf/v1` + Woo Store API remain for club/events/auth and as a shop fallback until GraphQL is live.

```powershell
cd frontend
copy .env.example .env
npm ci
npm run graphql:codegen   # after Settings for WooNuxt + WPGraphQL are installed
npm run dev
```

Required env: `GQL_HOST`, `NUXT_IMAGE_DOMAINS`, plus `NUXT_PUBLIC_WP_URL` / `NUXT_WP_URL` for the Nitro `/api/wp/*` REST proxy.

Open [http://localhost:3000](http://localhost:3000). Enable the bridge in `wp-config.php`:

```php
define( 'SNF_NUXT_BRIDGE', true );
define( 'SNF_NUXT_APP_URL', 'http://localhost:3000' );
```

WordPress plugins for WooNuxt: **Settings for WooNuxt** (installs WPGraphQL, WooGraphQL, Headless Login). Keep WooCommerce + `snf-payments` + theme `super-ninety-four`.

Auth: Nuxt `/login` posts to `snf/v1/auth/login` and stores a short-lived bearer cookie; WP redirects can also append `?snf_auth=`. Nitro proxies `/api/wp/*` → `/wp-json/*` (including Store API cart tokens).

**DreamHost / production:** run `npm run build` in `frontend/`, host Node (`node .output/server/index.mjs`), and reverse-proxy public Nuxt routes to that process on the same site host when possible so cookies stay first-party. WordPress keeps `/wp-admin`, `/wp-json`, `/graphql`, and webhooks. Set `SNF_NUXT_APP_URL` to the public Nuxt origin and `GQL_HOST` / `NUXT_PUBLIC_WP_URL` to WordPress.

**GitHub app monorepo:** commit `frontend/`, `wp-content/themes/super-ninety-four/`, `wp-content/plugins/snf-payments/`, docs, scripts, and workflows — not WordPress core (`wp-admin`, `wp-includes`).

## Prerequisites

- PHP 8.3+ with `mysqli` enabled
- MySQL 8.4 service `MySQL84` (installed and configured for this project)
- Node 20+ (theme asset builds + Nuxt app)

## Start the site

Prefer XAMPP Apache at [https://localhost/super-ninety-four/](https://localhost/super-ninety-four/) (matches `siteurl` / `home`).

Optional built-in PHP server (only if you also point WordPress URLs at it):

```powershell
.\scripts\start-server.ps1
```

Then open [http://localhost:8080](http://localhost:8080).

## Database (local)

| Setting  | Value        |
|----------|--------------|
| Host     | `127.0.0.1`  |
| Database | `wordpress`  |
| User     | `wpuser`     |
| Password | see `.mysql-local.json` / `wp-config.php` |

Credentials are also stored in `.mysql-local.json` (gitignored).

## Admin login

- URL: [https://localhost/super-ninety-four/wp-admin](https://localhost/super-ninety-four/wp-admin)
- User: `thesuperxcivapp`
- Password: `admin123!`

Change this password after first login. To reset locally: `php bin/reset-local-admin.php`.

## Theme integrations

Add these to **local and production** `wp-config.php` (gitignored; never commit secrets). Production deploy syncs only the theme folder — secrets stay on the server.

```php
// Stripe (live or test)
define( 'SNF_STRIPE_MODE', 'live' ); // or 'test'
define( 'SNF_STRIPE_PUBLISHABLE_KEY', 'pk_…' );
define( 'SNF_STRIPE_SECRET_KEY', 'sk_…' );
define( 'SNF_STRIPE_WEBHOOK_SECRET', 'whsec_…' );
define( 'SNF_STRIPE_TEST_PUBLISHABLE_KEY', 'pk_test_…' );
define( 'SNF_STRIPE_TEST_SECRET_KEY', 'sk_test_…' );
define( 'SNF_STRIPE_TEST_WEBHOOK_SECRET', 'whsec_…' );

// Supabase Stripe Sync Engine (SUPER NINETY FOUR PAYMENTS)
define( 'SNF_SUPABASE_URL', 'https://….supabase.co' );
define( 'SNF_SUPABASE_ANON_KEY', 'eyJ…' ); // or sb_publishable_…
define( 'SNF_SUPABASE_SERVICE_ROLE_KEY', 'eyJ…' ); // server-only; subscription lookups

// Expo lead rider map (pk token; also mirrored to snf_mapbox_token option)
// DreamHost production: prefer GitHub secret SNF_MAPBOX_TOKEN (Mapbox sync / Deploy
// writes snf_mapbox_token via WP-CLI). Optional: define the same constant in that
// environment's wp-config.php to override the option.
define( 'SNF_MAPBOX_TOKEN', 'pk.…' );
// Optional: refresh driving polylines after deploy
// wp eval-file wp-content/themes/super-ninety-four/bin/snf-sync-mapbox-routes.php

// X Ads Conversion API (or set env X_PIXEL_TOKEN — see .env.example)
define( 'X_PIXEL_TOKEN', '…' );
```

Or set Mapbox / Supabase keys in **WP Admin → WooCommerce → SNF Stripe** (includes an **API health** panel for Stripe / Supabase / Mapbox probes).

### PHP libraries (Composer)

The theme ships `stripe/stripe-php` and PSR-4 autoload for `SNF\` under `wp-content/themes/super-ninety-four/`. After cloning or when `vendor/` is missing:

```powershell
cd wp-content\themes\super-ninety-four
composer install --no-dev
```

Deploy CI runs `composer install --no-dev` and `npm ci && npm run build`, then rsyncs the theme (including generated `vendor/` and `dist/`) plus `wp-content/plugins/snf-payments/`, and activates the payments plugin when WP-CLI is available. Legacy `inc/*.php` paths are thin shims to `app/Services/`.

### SUPER NINETY FOUR Payments (WooCommerce gateway)

Plugin: `wp-content/plugins/snf-payments/` (not Automattic WooPayments). Club Apply → Woo cart → classic checkout + Stripe Payment Element.

1. Activate **SUPER NINETY FOUR Payments** under **Plugins**.
2. Enable it at **WooCommerce → Settings → Payments → SUPER NINETY FOUR**.
3. Keys prefer theme / `SNF_STRIPE_*` / **WooCommerce → SNF Stripe**; gateway settings are fallbacks.
4. Point a Stripe webhook (primary) at:

`https://YOUR-DOMAIN/wp-json/snf-payments/v1/stripe/webhook`

Events: `payment_intent.succeeded`, `payment_intent.payment_failed`, `charge.refunded`.

#### Membership Woo SKUs (theme-seeded)

| SKU | Role |
|-----|------|
| `membership-application` | Application fee ($97) |
| `membership-initiation` | Initiation fee ($75,000) |
| `membership-back-creek` | Back Creek dues |
| `membership-badlands` | Badlands dues |
| `membership-regions-ne` | Regions NE dues |
| `membership-city-to-city` | City to City dues |

Club Critical / **SNF Stripe** → **Ensure membership products**, then **Sync Stripe membership catalog** (creates Products/Prices for the active mode and stores `_snf_stripe_price_id_{test|live}` on each product). To re-link known Stripe ids after a catalog recreate: `php -r "define('WP_USE_THEMES', false); require 'wp-load.php'; require get_template_directory() . '/bin/snf-apply-stripe-catalog-ids.php';"`. Configure webhooks on both sandbox and live Stripe accounts (public HTTPS URL; localhost cannot receive Stripe events).

#### Stripe webhook (theme / Checkout Session bridge)

Also register:

`https://YOUR-DOMAIN/wp-json/snf/v1/stripe/webhook`

Events: `checkout.session.completed`, `checkout.session.async_payment_succeeded`, `payment_intent.succeeded`, `charge.refunded`.

Activations always run through WooCommerce order hooks (`snf_process_membership_order`).
### X Ads Pixel + Conversion API

Theme service `app/Services/x-ads-pixel.php`:

- **Web:** exact Universal Website Tag with `twq('config','pp813')` on every front-end page via `wp_head`
- **Server:** `POST https://ads-api.x.com/12/measurement/conversions/pp813` using `X_PIXEL_TOKEN` (env or `define( 'X_PIXEL_TOKEN', … )` in wp-config). See `.env.example`
- **Dedupe:** Purchase / sign-up share the same `conversion_id` between browser `twq('event')` and CAPI
- **Event IDs (CAPI):** Purchase `pp814`, Sign up `pp815`, Add to cart `pp817`, Checkout Initiated `rjdo4` (WooCommerce checkout; regenerate `X_PIXEL_TOKEN` if CAPI 403s on new tags). Base web config stays `pp813`.

Captures `twclid` from the landing URL into a cookie for CAPI identifiers; also sends hashed email/phone when available, else IP + User-Agent.

### Marketing / CRM

- **SureContact** (optional) — CRM inbox if installed on the host
- **SureForms** and **OttoKit** (`suretriggers`) are **not** part of the stack; deploy deletes them when WP-CLI is available

Club roles (`snf_member`, `snf_reciprocal`, `snf_staff`, `snf_applicant`) and member-area redirects live in the theme (`app/Services/access-control.php`). Content Control and Code Snippets are not required.

**BuddyPress is not required.** Community, messages, Expo marketplace, and membership gating are theme-native (`community.php`, `messages.php`, `b2b-marketplace.php`, `memberships.php`). Deploy deactivates BuddyPress when WP-CLI is available.

Transactional Apply / workshop checkout / Woo cart stay theme-owned. Contact / Newsletter use blank-canvas + `snf/form-slot` for editor-managed forms.

### Club hubs (custom, no BuddyPress)

| Surface | URL | Gate |
|---------|-----|------|
| Expo marketplace + RFQ | `/expo/` | Members only; Vendor/Professional directory + register cards + RFQ |
| Select events (members) | `/select-events-by-members/` | Member roles |
| Select events (public) | `/select-events-by-non-members/` | Public |
| Community circles | `/community/` | Member roles |
| Messages (desk + peer DM REST) | `/messages/` | Member roles |
| Membership / tickets | Woo My Account | Member roles |

Verify locally or on production:

```bash
wp eval-file wp-content/themes/super-ninety-four/bin/snf-verify-club-stack.php
```

### After deploy

1. Confirm `SNF_STRIPE_*` (and optional Supabase/Mapbox) exist in DreamHost `wp-config.php`.
2. Confirm theme `vendor/autoload.php` and `dist/main.js` / `dist/main.css` exist (CI builds them).
3. Confirm **SUPER NINETY FOUR Payments** is active and **BuddyPress** is inactive.
4. Visit **Settings → Permalinks** and Save once (or rely on deploy `wp rewrite flush`).
5. In Club Critical / SNF Stripe: ensure membership products, sync Stripe catalog for the active mode, confirm both webhook URLs + secrets.
6. Smoke-test Apply → Checkout, member `/expo/` directory + RFQ, `/community/` join, `/messages/`, `/my-account/membership/`, and Select Events.

### Videos & Audio library

Theme-owned media stack (`inc/media-library.php`):

- **CPTs:** `snf_video` (YouTube library), `snf_audio` (channels / episodes)
- **Taxonomies:** `snf_media_topic`, `snf_media_series`, `snf_audio_channel`, `snf_broadcast_format`
- **Hub:** `/videos-audio/` → `page-templates/videos-audio.php`
- **Archives:** `/library/videos/`, `/library/audio/`
- **Event products:** Attendance mode (in person / virtual / hybrid / audio), live status, provider (YouTube Live, external webinar, HLS audio, WebRTC room), venue fields
- **Settings:** WP Admin → Videos & Audio → Settings (ICE servers, defaults, privacy-enhanced YouTube)
- **REST:** `snf/v1/media/videos`, `snf/v1/media/audio`, `snf/v1/media/live/{id}`, `snf/v1/media/room/{room}/signal`

After deploy, visit **Settings → Permalinks** and Save once so media rewrite rules flush.

### Video Newsletter

`/newsletter/` is a dedicated landing (`templates/newsletter.html` → `page-templates/newsletter.php`) with a working subscribe form and a "Latest videos" grid from the `snf_video` library. YouTube fallback: `https://www.youtube.com/@williamslist`.

- Signups are stored in WP Admin → **SNF Club → Newsletter Subscribers** (`snf_subscriber` CPT) and emailed to the site admin. Override the notify address with the `snf_newsletter_notify_email` filter; override the channel with `snf_newsletter_youtube_url`.
- The form uses a nonce, a honeypot, and duplicate-email detection. Published videos appear automatically; if none exist, the page links to the YouTube channel.

YouTube library sync:

- `bin/snf-sync-youtube-videos.php` pulls the public RSS feed for channel `UCbhI6iw4w753-hcEKdF3Ugg` (`snf_youtube_channel_id` filter) and creates `snf_video` posts. It runs on every deploy, twice daily via WP-Cron (`snf_youtube_video_sync`), or manually with `wp eval-file wp-content/themes/super-ninety-four/bin/snf-sync-youtube-videos.php`.
- Duplicate uploads are detected by `_snf_youtube_id`; thumbnails fall back to YouTube's `i.ytimg.com` URLs.

Daily X post:

- `app/Services/x-daily-post.php` posts the newest library video to X once daily (`snf_x_daily_post` cron). Status and a **Post now** button live at WP Admin → **SNF Club → X Daily Post**.
- Requires a write-capable X API v2 bearer token set **outside git** as `X_API_BEARER_TOKEN` (env) or `SNF_X_BEARER_TOKEN` (wp-config). Without it the job is a no-op and records an error in the status page. Filter the copy with `snf_x_daily_post_text`.

### Auto-managed pages

On `init`, the theme creates/updates: Home, About, Apply, Under Consideration, Member Login, Messages, Billing Details, Select Events (members/non-members), Expo (`/expo/`), Videos & Audio hub, service inquiry landings, and the Reciprocal hub. Reciprocal clubs themselves are WooCommerce products.

## Notes

- `wp-config.php` is gitignored — keep local credentials out of git.
- Custom themes/plugins belong in `wp-content/themes` and `wp-content/plugins`.
- WP-CLI is available as `php wp-cli.phar ...` in the project root.
- Theme deploy: `.github/workflows/deploy.yml` → DreamHost `super-ninety-four` theme path only.
