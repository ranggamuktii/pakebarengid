# Admin deploy checklist

When deploying to production, ensure the admin-related env and config are correct. Run these steps on the server where the app is deployed.

1. Verify environment variables

-   Check the `.env` values or process environment variables for these keys:
    -   `ADMIN_ALLOWED_IPS`
    -   `ADMIN_ACCESS_TOKEN`

Use the included script to quickly dump values (recommended):

```bash
php scripts/check-admin-env.php
# output is printed and appended to storage/logs/admin-env-check.log
```

2. Clear cached configuration (if any)

If your deploy process runs `php artisan config:cache` you must clear and rebuild the config after changing `.env`:

```bash
php artisan config:clear
php artisan cache:clear
# optional: php artisan config:cache
```

3. Trusted proxies

If your production front is behind a load balancer or reverse proxy, make sure your app trusts the proxy so `Request::ip()` returns the correct client IP. Options:

-   Configure Laravel `App\Http\Middleware\TrustProxies` (or set `TRUSTED_PROXIES` env) to include your proxy IP(s) or `*` when appropriate.
-   Alternatively add proxy IPs to `ADMIN_ALLOWED_IPS` if you expect requests to appear from a particular proxy.

4. Check logs if 403 still happens

Tail the Laravel logs and search for the messages:

```bash
tail -n 200 storage/logs/laravel.log | grep -i "Blocked admin\|Non-admin user tried\|missing admin token\|admin token"
```

The middleware writes specific warnings to the log to make it clear why a request was rejected.

5. Quick remediation

-   If you want to disable IP/token blocking immediately, ensure `ADMIN_ALLOWED_IPS` and `ADMIN_ACCESS_TOKEN` are empty in the environment, run `php artisan config:clear`, then re-test.
-   Preferably set a secret `ADMIN_ACCESS_TOKEN` instead of leaving admin path completely open.
