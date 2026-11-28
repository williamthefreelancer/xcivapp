# Tribe homepage — Help nav / orphans

| Missing | Path | Impact | Status |
|---------|------|--------|--------|
| WP DB Primary menu may still store old “Help” / “Membership” → `#help` / `#pricing` if menu was customized in admin | WP Appearance → Menus / `theme-menus` sync | Header can keep stale items until blueprint re-sync or manual edit | open |
| Legacy `snf_get_home_help_cards()` / `snf_get_home_circuit_cards()` unused on front page | `app/Services/home.php` | Dead payload retained for filters/back-compat; not rendered | mitigated |
| `#help` / `#circuit` / `#pricing` scroll anchors kept in CSS only | `assets/css/main.css`, `frontend/assets/css/main.css` | Harmless leftover for old links/ads | mitigated |
