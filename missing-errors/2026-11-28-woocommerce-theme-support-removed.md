# WooCommerce theme support removed

| What | Path | Impact | Status |
|------|------|--------|--------|
| `add_theme_support( 'woocommerce' )` removed | `app/Services/woocommerce-serp.php` → `snf_woocommerce_setup()` | Theme no longer declares Woo catalog support | mitigated |
| Shop / taxonomy / product-search FSE templates deleted | `templates/archive-product.html`, `taxonomy-product_*.html`, `product-search-results.html`, `woocommerce/archive-product.php` | Catalog SERP gone; archives redirect home via `archive-retirement.php` | mitigated |
| Marketplace assets gated off in home-only | `snf_needs_marketplace_assets()` | No chips/SERP JS on front | mitigated |
| Cart/checkout/account overrides + endpoints kept | `woocommerce-fse.php`, `woocommerce-endpoints.php`, `woocommerce/` (non-archive) | Still present but store pages deleted in home-only — URLs 404 until restored | open |
| Membership/ticket commerce still Woo-coupled | `memberships.php`, `ticket-commerce.php` | Plugin may still be active; no themed storefront | open |

Narrow removal only (per WC theme support map). Full plugin teardown not done.
