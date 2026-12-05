# WooCommerce theme support removed

| What | Path | Impact | Status |
|------|------|--------|--------|
| `add_theme_support( 'woocommerce' )` removed | `app/Services/woocommerce-serp.php` → `snf_woocommerce_setup()` | Theme no longer declares Woo catalog support | mitigated |
| Shop / taxonomy / product-search FSE templates deleted | `templates/archive-product.html`, `taxonomy-product_*.html`, `product-search-results.html`, `woocommerce/archive-product.php` | Catalog SERP gone; archives redirect home via `archive-retirement.php` | mitigated |
| Marketplace assets gated off in home-only | `snf_needs_marketplace_assets()` | No chips/SERP JS on front | mitigated |
| Cart/checkout/account overrides + endpoints | deleted with landing-only teardown | see `2026-12-05-landing-only-commerce-removed.md` | fixed |
| Membership/ticket commerce | deleted | Woo + SNF Payments removed | fixed |

Superseded by full landing-only commerce teardown (2026-12-05).
