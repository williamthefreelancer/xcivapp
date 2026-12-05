# Landing-only: commerce removed

| What | Path / detail | Impact | Status |
|------|---------------|--------|--------|
| Deleted WooCommerce plugin | `wp-content/plugins/woocommerce/` | No shop/cart/checkout | fixed |
| Deleted SNF Payments plugin | `wp-content/plugins/snf-payments/` | No Stripe Payment Element gateway | fixed |
| Deleted WooNuxt GraphQL stack | `settings-for-woonuxt`, `wp-graphql`, `wp-graphql-headless-login` | No headless store | fixed |
| Theme Bootstrap slimmed | `app/Support/Bootstrap.php` — home/newsletter/menus/SEO/FSE only | Club/commerce services not loaded | fixed |
| Commerce theme services deleted | Stripe, Woo FSE/SERP/endpoints, tickets, memberships, Nuxt REST, dashboards, etc. | Dead code removed | fixed |
| Theme `woocommerce/` overrides deleted | cart/checkout/myaccount templates | N/A without Woo | fixed |
| Deploy theme-only | `.github/workflows/deploy.yml` | No snf-payments/Nuxt rsync; WP-CLI deactivates commerce plugins on host | fixed |
| Local `active_plugins` | SureContact + WPvivid only | Matches landing stack | fixed |
| Stripe Composer dep removed | theme `composer.json` | No `stripe/stripe-php` | fixed |
| Orphan Woo DB tables / product posts | `wp_*woocommerce*`, `product` CPT rows | Leftover until manual DB cleanup; URLs 404 / redirect home | open |
| `frontend/` Nuxt WooNuxt app | `frontend/` | Deleted from repo; not deployed | fixed |
| Production host plugin folders | DreamHost `wp-content/plugins/` | Removed on next Deploy WP-CLI step (best-effort) | open |
