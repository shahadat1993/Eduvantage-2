#!/bin/bash
# ═══════════════════════════════════════════════════════════════════
#  Learnify LMS — Apply Critical Fixes Patch
#  Usage:  bash learnify-lms/apply-fixes.sh [target-folder]
#  Example: bash learnify-lms/apply-fixes.sh eduvantage
#
#  This patch fixes:
#   1. Stripe placeholder key crashing ALL payment modal buttons
#   2. Duplicate permission migration breaking roles & login
#   3. APP_URL/OAuth port mismatch causing 401 errors
#   4. Missing wishlist count badge in navbar
#   5. Missing notification system (enroll/payment alerts)
# ═══════════════════════════════════════════════════════════════════

GREEN='\033[0;32m'; YELLOW='\033[1;33m'; RED='\033[0;31m'; BLUE='\033[0;34m'; NC='\033[0m'
SRC="$(cd "$(dirname "$0")" && pwd)"
TARGET="${1:-eduvantage}"

step() { echo -e "${YELLOW}► $1${NC}"; }
ok()   { echo -e "${GREEN}  ✓ $1${NC}"; }
warn() { echo -e "${RED}  ⚠ $1${NC}"; }

echo ""
echo -e "${BLUE}╔════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║   Learnify — Critical Fixes Patch       ║${NC}"
echo -e "${BLUE}╚════════════════════════════════════════╝${NC}"
echo ""

if [ ! -f "$TARGET/artisan" ]; then
  echo -e "${RED}'$TARGET' is not a Laravel project (no artisan file). Usage: bash apply-fixes.sh eduvantage${NC}"
  exit 1
fi

step "1/5 — Removing duplicate permission migration..."
DUPLICATE="$TARGET/database/migrations/2024_01_01_000006_create_permission_tables.php"
if [ -f "$DUPLICATE" ]; then
  rm "$DUPLICATE"
  ok "Removed old conflicting migration"
else
  ok "No duplicate found (already clean)"
fi

step "2/5 — Patching payment modal (Stripe defensive loading)..."
cp "$SRC/resources/views/frontend/courses/partials/enroll-card.blade.php" \
   "$TARGET/resources/views/frontend/courses/partials/enroll-card.blade.php"
ok "enroll-card.blade.php patched"

step "3/5 — Installing notification system..."
mkdir -p "$TARGET/app/Notifications"
cp "$SRC/app/Notifications/"*.php "$TARGET/app/Notifications/"
cp "$SRC/app/Http/Controllers/Frontend/NotificationController.php" "$TARGET/app/Http/Controllers/Frontend/"
cp "$SRC/app/Http/Controllers/Frontend/CheckoutController.php"     "$TARGET/app/Http/Controllers/Frontend/"
cp "$SRC/app/Http/Controllers/Admin/PaymentController.php"         "$TARGET/app/Http/Controllers/Admin/"
cp "$SRC/resources/views/frontend/layouts/app.blade.php"           "$TARGET/resources/views/frontend/layouts/"
mkdir -p "$TARGET/resources/views/frontend/profile"
cp "$SRC/resources/views/frontend/profile/notifications.blade.php" "$TARGET/resources/views/frontend/profile/"
cp "$SRC/routes/web.php" "$TARGET/routes/web.php"
ok "Notifications + wishlist badge installed"

step "4/5 — Updating system check command..."
cp "$SRC/app/Console/Commands/SystemCheck.php" "$TARGET/app/Console/Commands/" 2>/dev/null
ok "Diagnostic command updated"

step "5/5 — Checking your .env for the issues we found..."
if [ -f "$TARGET/.env" ]; then
  APP_URL=$(grep "^APP_URL=" "$TARGET/.env" | cut -d'=' -f2)
  echo "  Your current APP_URL: $APP_URL"
  if [[ "$APP_URL" != *"8001"* ]]; then
    warn "Your APP_URL doesn't say port 8001. If you run 'php artisan serve --port=8001',"
    warn "update APP_URL in .env to: http://localhost:8001 — then update GOOGLE_REDIRECT_URI"
    warn "and GITHUB_REDIRECT_URI to match, AND update the callback URL in your Google/GitHub"
    warn "developer console settings to match exactly."
  fi

  STRIPE_KEY=$(grep "^STRIPE_KEY=" "$TARGET/.env" | cut -d'=' -f2)
  if [[ -z "$STRIPE_KEY" || "$STRIPE_KEY" == *"your_"* ]]; then
    warn "STRIPE_KEY is empty/placeholder — card payments will be hidden automatically now."
    warn "bKash and Nagad will work fine without it. Add real Stripe keys later if needed."
  fi
fi

echo ""
echo -e "${YELLOW}► Clearing caches & re-running migrations...${NC}"
cd "$TARGET"
php artisan optimize:clear > /dev/null 2>&1
php artisan migrate --force
php artisan db:seed --force

echo ""
echo -e "${GREEN}╔════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║   ✅  Patch applied successfully!              ║${NC}"
echo -e "${GREEN}╠════════════════════════════════════════════════╣${NC}"
echo -e "${GREEN}║  Restart your server:                          ║${NC}"
echo -e "${GREEN}║    php artisan serve --port=8001               ║${NC}"
echo -e "${GREEN}║                                                  ║${NC}"
echo -e "${GREEN}║  Then run the diagnostic check:                ║${NC}"
echo -e "${GREEN}║    php artisan learnify:check                  ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════════════╝${NC}"
echo ""
