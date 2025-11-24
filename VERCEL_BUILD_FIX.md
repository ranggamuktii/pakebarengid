# 🔧 Vercel Deployment Fix - Build Failure Resolution

## Masalah yang Ditemukan

Deployment Vercel gagal karena:

1. ❌ **Build assets tidak tersedia** - `/public/build` di-ignore di `.gitignore`
2. ❌ **Konfigurasi `vercel.json` kurang lengkap** - tidak ada `builds` configuration
3. ❌ **Duplikasi `functions` key** dalam `vercel.json`
4. ❌ **Routing static assets salah** - mengarah ke `/public/build/$1` bukan `/build/$1`

## Solusi yang Diterapkan

### 1. Update `.gitignore`

```diff
 /node_modules
-/public/build
+# Don't ignore build output - Vercel needs it or will build it
+# /public/build
 /public/hot
```

**Alasan:** Vercel perlu akses ke build assets atau harus build sendiri. Dengan commit build assets, deployment lebih cepat dan reliable.

### 2. Update `vercel.json`

```json
{
    "version": 2,
    "functions": {
        "api/index.php": {
            "runtime": "vercel-php@0.7.4",
            "maxDuration": 30
        }
    },
    "builds": [
        {
            "src": "package.json",
            "use": "@vercel/static-build",
            "config": {
                "distDir": "public"
            }
        }
    ],
    "routes": [
        {
            "src": "/build/(.*)",
            "dest": "/build/$1" // ← Perbaiki: bukan /public/build/$1
        }
        // ... other routes
    ]
}
```

**Perubahan:**

-   ✅ Tambah `builds` configuration untuk static build
-   ✅ Fix routing static assets (hapus `/public/` prefix)
-   ✅ Hapus duplikasi `functions` key
-   ✅ Set `distDir` ke `public` directory

### 3. Update `package.json`

```json
{
    "scripts": {
        "dev": "vite",
        "build": "vite build",
        "vercel-build": "npm run build" // ← Tambah untuk Vercel
    }
}
```

### 4. Update `.gitattributes`

```diff
+# Shell scripts MUST use LF for Vercel
+*.sh text eol=lf
```

**Alasan:** Vercel runs di Linux, butuh LF line endings untuk shell scripts.

### 5. Build Assets Locally

```bash
npm run build
```

Commit build assets ke git agar Vercel langsung deploy tanpa build ulang.

## Files Changed

-   ✅ `.gitignore` - Allow `/public/build` directory
-   ✅ `.gitattributes` - Force LF for shell scripts
-   ✅ `vercel.json` - Fix configuration
-   ✅ `package.json` - Add `vercel-build` script
-   ✅ `public/build/*` - Committed build assets
-   ✅ `vercel-build.sh` - Build script (optional, untuk custom build)

## Deployment Strategy

### Option A: Pre-built Assets (Current - RECOMMENDED)

✅ Build assets locally
✅ Commit to git
✅ Vercel deploys immediately

**Pros:**

-   Faster deployment
-   Consistent builds
-   No build errors on Vercel

**Cons:**

-   Larger repo size
-   Must rebuild locally before commit

### Option B: Build on Vercel

❌ Don't commit `/public/build`
✅ Let Vercel run `npm run build`

**Pros:**

-   Smaller repo size
-   Always fresh build

**Cons:**

-   Slower deployment
-   Possible build failures

## Testing

Setelah push, Vercel akan:

1. ✅ Detect `package.json`
2. ✅ Run `npm install` (or use committed build)
3. ✅ Run `npm run vercel-build` (or skip if assets exist)
4. ✅ Deploy to production

## Verification

Check deployment status:

```bash
# In Vercel Dashboard
- Go to Deployments
- Check latest deployment
- Should see "Ready" status

# Or via CLI
vercel ls
```

## Next Steps

If deployment still fails:

1. **Check Vercel Logs**

    - Dashboard > Deployments > View Function Logs
    - Look for PHP errors, missing env vars

2. **Verify Environment Variables**

    - All required variables set in Vercel Dashboard
    - See `VERCEL_ENV_VARIABLES.md`

3. **Test Locally**

    ```bash
    npm run build
    php artisan serve
    # Visit http://localhost:8000
    ```

4. **Check Runtime Logs**
    ```bash
    vercel logs [deployment-url]
    ```

## Common Issues After This Fix

### Issue: 404 on routes

**Solution:** Routes order is correct in `vercel.json`, check environment variables.

### Issue: 419 CSRF Error

**Solution:**

```
SESSION_DRIVER=cookie
SESSION_DOMAIN=.your-domain.vercel.app
SESSION_SECURE_COOKIE=true
```

### Issue: Assets not loading

**Solution:** Check browser console, verify `/build/` URLs are correct.

---

**Fixed:** November 25, 2025
**Commit:** `613ed8b` - Fix Vercel deployment: update build config, include build assets, fix routing
