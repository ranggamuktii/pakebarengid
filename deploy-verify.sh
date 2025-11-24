#!/bin/bash

# Post-Deployment Verification Script
# Run this after successful deployment to verify everything works

DOMAIN="$1"

if [ -z "$DOMAIN" ]; then
    echo "Usage: ./deploy-verify.sh https://your-domain.vercel.app"
    exit 1
fi

echo "🔍 Verifying deployment on: $DOMAIN"
echo ""

# Test endpoints
ENDPOINTS=(
    "/"
    "/login"
    "/register"
    "/api/products"
)

SUCCESS=0
FAILED=0

for endpoint in "${ENDPOINTS[@]}"; do
    URL="$DOMAIN$endpoint"
    echo -n "Testing $URL ... "
    
    STATUS=$(curl -s -o /dev/null -w "%{http_code}" "$URL")
    
    if [ "$STATUS" -eq 200 ] || [ "$STATUS" -eq 302 ]; then
        echo "✅ $STATUS"
        ((SUCCESS++))
    else
        echo "❌ $STATUS"
        ((FAILED++))
    fi
done

echo ""
echo "📊 Results:"
echo "   ✅ Success: $SUCCESS"
echo "   ❌ Failed: $FAILED"
echo ""

if [ $FAILED -eq 0 ]; then
    echo "🎉 All endpoints are working!"
else
    echo "⚠️  Some endpoints failed. Check Vercel logs:"
    echo "   vercel logs $DOMAIN"
fi
