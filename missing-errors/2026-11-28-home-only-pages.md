# Home-only pages

| What | Path / slug | Impact | Status |
|------|-------------|--------|--------|
| All WP pages except Home deleted | `snf_delete_all_pages_except_home()` / `snf_home_only_pages_v1` | Apply, Select Events, Community, Messages, legal, Woo store pages (`shop`/`cart`/`checkout`/`my-account`) removed | mitigated |
| Theme no longer recreates non-home pages | `snf_get_site_pages()` = `home` only | `snf_ensure_site_pages()` will not restore hubs | mitigated |
| WooCommerce store page options cleared | `woocommerce_*_page_id` → `0` | Cart/checkout/account URLs 404 until pages restored or WC disabled | open |
| Woo theme support + catalog templates removed | see `2026-11-28-woocommerce-theme-support-removed.md` | Shop SERP gone; aligns with home-only | mitigated |
| Footer legal + account menus emptied | `snf_get_footer_legal_links()`, theme menus v`2.40.0` | No Privacy/Terms/Cookie or account hub links | mitigated |
| Archive / Expo redirects retargeted to `/` | `archive-retirement.php` | Safe with home-only pages | fixed |

Run once: `php wp-content/themes/super-ninety-four/bin/snf-home-only-pages.php`
