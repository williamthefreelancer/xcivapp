# Supabase probe fail (paused project)

| Missing | Path / detail | Impact | Status |
|---------|---------------|--------|--------|
| `SUPER NINETY FOUR PAYMENTS` paused | project `evzjkydniknyfjftfutv` → NXDOMAIN / catalog RPC fail | Club integrations pulse shows Supabase fail; Stripe catalog unavailable | fixed — restored to `ACTIVE_HEALTHY` |
| Sibling project still paused | `super-ninety-four` (`ajlvjhifhflfxlognpgm`) | Unrelated to payments probe unless used elsewhere | fixed — restored to `ACTIVE_HEALTHY` |

## Notes

- Local health after restore: `supabase_probe=ok`, catalog count `8`.
- Re-probe in Club / SNF Stripe refreshes `snf_api_health_cache` on each environment.
