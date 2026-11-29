# Retired City Club Private Party + SN4 services

| What | Path / slug | Impact | Status |
|------|-------------|--------|--------|
| City Club Private Party product | `the-city-club-private-party` | Hard-delete via `snf_retire_removed_gathering_event_products()` v4; URLs 301 → Apply (workshop) | mitigated |
| Thank-you page (manually deleted on live) | `thank-you-city-club-private-party` | Added to obsolete page purge + v4 retire | fixed |
| Service inquiry pages (manually deleted on live) | `service-inquiries`, litter/courier/janitorial aliases | Hard-delete via service-quote retire v4 + obsolete slugs | fixed |
| Ensure hook removed | `snf_ensure_city_club_private_party_product` | Product no longer recreated on `init` | fixed |
| Apply CTA retarget | `snf_get_apply_landing_url()` | Now Lifestyle Concierge Club Workshop | fixed |
| Templates removed | `template-parts/gathering-city-club-private-party.php`, `patterns/listings-service-inquiries.php` | Deleted from theme | fixed |
| Services shop facet / dashboard lane | `product_cat=services`, My Account Services slider | Removed from SERP cats + dashboard listings | fixed |
| Live City Club product still published until deploy | `www.superninetyfour.com/product/the-city-club-private-party/` | Needs theme deploy so hard-delete + redirect run | open |
