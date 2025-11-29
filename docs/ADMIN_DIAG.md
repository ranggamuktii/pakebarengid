Admin diagnostics and temporary whitelist
=====================================

This file documents how to temporarily enable admin diagnostics and how to whitelist an IP for the Filament admin panel.

1) Enable diagnostic header (temporary)

- In production, set `ADMIN_DIAG=true` in the environment (Hostinger panel or `.env`).
- Clear config and cache, then restart PHP/LiteSpeed or workers:

```bash
php artisan config:clear
php artisan cache:clear
# then restart PHP/LiteSpeed via control panel
```

- Visit `https://your-site/admin-panel` and inspect response headers. If the app blocked access you'll see one of:
  - `X-Admin-Diagnostic: ip-restricted` — blocked by `RestrictAdminByIp`
  - `X-Admin-Diagnostic: missing-admin-token` — blocked by `EnsureAdminSecret`

2) Whitelist an IP (temporary)

- Add the IP (or comma-separated IPs) to `ADMIN_ALLOWED_IPS` in `.env` or Hostinger environment, e.g.

```
ADMIN_ALLOWED_IPS=145.223.108.160
```

- Then run:

```bash
php artisan config:clear
php artisan cache:clear
# restart PHP/LiteSpeed
```

3) Revert diagnostics

- After troubleshooting, set `ADMIN_DIAG=false` and clear config/cache again.

Security note
- Whitelisting IPs reduces attack surface but is brittle on dynamic IPs. Prefer token + 2FA + strong admin accounts for production.
