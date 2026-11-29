# Tribe homepage — Help nav / orphans

| Missing | Path | Impact | Status |
|---------|------|--------|--------|
| WP DB Primary menu may still store old “Help” / “Membership” → `#help` / `#pricing` if menu was customized in admin | WP Appearance → Menus / `theme-menus` sync | Header can keep stale items until blueprint re-sync or manual edit | mitigated |
| `#pricing` scroll anchor kept in CSS only | `assets/css/main.css`, `frontend/assets/css/main.css` | Harmless leftover for old links/ads | mitigated |
| Legacy `snf_get_home_circuit_cards()` unused on front page | `app/Services/home.php` | Circuit payload retained for filters/back-compat; XCIV Social help section now uses `snf_get_home_help_cards()` | mitigated |

## Nav (2026-11-29)

Primary header / page order: Help → Society → Fit → Newsletter (`/#help`, `/#society`, `/#fit`, `/#newsletter`). Blueprint version `2.42.0-help-before-society`.
