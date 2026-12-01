# Production Mapbox token missing

| Missing | Path / detail | Impact | Status |
|---------|---------------|--------|--------|
| `SNF_MAPBOX_TOKEN` / `snf_mapbox_token` unset on DreamHost | `GET /wp-json/snf/v1/expo/bootstrap` → empty `mapboxToken`; routes `geometrySource=seed` | Expo lead-rider map inactive on live; Directions polylines not warmed | mitigated |
| Deploy did not push Mapbox secret | `.github/workflows/deploy.yml` | Theme/Nuxt shipped without token option or Nuxt env | mitigated — `SNF_MAPBOX_TOKEN` secret + Mapbox sync workflow |

## Notes

- Local `wp-config.php` already defines `SNF_MAPBOX_TOKEN` (health `ok`).
- Fix path: GitHub secret `SNF_MAPBOX_TOKEN` → `mapbox-sync.yml` / deploy WP-CLI `option update` + route sync + Nuxt `NUXT_PUBLIC_MAPBOX_TOKEN`.
