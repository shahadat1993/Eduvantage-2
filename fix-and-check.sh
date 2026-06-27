#!/bin/bash
# ═══════════════════════════════════════════════════════════════
#  Learnify LMS — Fix & Diagnostic Script
#  Run this directly INSIDE your eduvantage folder:
#     bash fix-and-check.sh
# ═══════════════════════════════════════════════════════════════

GREEN='\033[0;32m'; YELLOW='\033[1;33m'; RED='\033[0;31m'; BLUE='\033[0;34m'; NC='\033[0m'

step() { echo -e "${YELLOW}► $1${NC}"; }
ok()   { echo -e "${GREEN}  ✓ $1${NC}"; }
warn() { echo -e "${RED}  ✗ $1${NC}"; }

echo ""
echo -e "${BLUE}╔════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║   Learnify — Fix & Diagnostic Script    ║${NC}"
echo -e "${BLUE}╚════════════════════════════════════════╝${NC}"
echo ""

if [ ! -f "artisan" ]; then
  warn "This doesn't look like a Laravel project root (no 'artisan' file found)."
  echo "  cd into your eduvantage folder first, then re-run: bash fix-and-check.sh"
  exit 1
fi

# ── 1. Remove duplicate/old permission migration ────────────────
step "Checking for duplicate permission table migrations..."
CUSTOM_MIGRATION="database/migrations/2024_01_01_000006_create_permission_tables.php"
SPATIE_COUNT=$(ls database/migrations/ | grep -c "create_permission_tables")

if [ "$SPATIE_COUNT" -gt 1 ] && [ -f "$CUSTOM_MIGRATION" ]; then
  rm "$CUSTOM_MIGRATION"
  ok "Removed duplicate old permission migration (was conflicting with Spatie's own migration)"
else
  ok "No duplicate permission migrations found"
fi

# ── 2. Check APP_URL matches the port you actually run on ───────
step "Checking APP_URL against common dev ports..."
if [ -f ".env" ]; then
  APP_URL=$(grep "^APP_URL=" .env | cut -d'=' -f2)
  echo "  Current APP_URL: $APP_URL"
  echo "  ⚠ Make sure this EXACTLY matches the port you run 'php artisan serve' with."
  echo "  ⚠ If you run on port 8001, APP_URL must be http://localhost:8001 (not 8000)."
else
  warn ".env file not found — copy .env.example to .env first"
fi

# ── 3. Check OAuth credentials aren't placeholders ───────────────
step "Checking OAuth credentials..."
if [ -f ".env" ]; then
  GOOGLE_ID=$(grep "^GOOGLE_CLIENT_ID=" .env | cut -d'=' -f2)
  GITHUB_ID=$(grep "^GITHUB_CLIENT_ID=" .env | cut -d'=' -f2)
  STRIPE_KEY=$(grep "^STRIPE_KEY=" .env | cut -d'=' -f2)

  if [[ "$GOOGLE_ID" == "your_google_client_id" || -z "$GOOGLE_ID" ]]; then
    warn "GOOGLE_CLIENT_ID is still a placeholder — Google login will show a 401 error until you set real credentials"
  else
    ok "GOOGLE_CLIENT_ID looks configured"
  fi

  if [[ "$GITHUB_ID" == "your_github_client_id" || -z "$GITHUB_ID" ]]; then
    warn "GITHUB_CLIENT_ID is still a placeholder — GitHub login will show a 401 error until you set real credentials"
  else
    ok "GITHUB_CLIENT_ID looks configured"
  fi

  if [[ "$STRIPE_KEY" == "pk_test_your_stripe_publishable_key" || -z "$STRIPE_KEY" ]]; then
    warn "STRIPE_KEY is still a placeholder — card payments will be disabled (bKash/Nagad will still work fine)"
  else
    ok "STRIPE_KEY looks configured"
  fi
fi

# ── 4. Re-run migrations fresh ───────────────────────────────────
echo ""
read -p "Wipe and re-seed the database now? (y/N): " confirm
if [[ "$confirm" == "y" || "$confirm" == "Y" ]]; then
  step "Wiping and re-seeding database..."
  php artisan db:wipe --force
  php artisan migrate --seed --force
  ok "Database reset complete"
fi

# ── 5. Clear all caches ──────────────────────────────────────────
step "Clearing caches..."
php artisan optimize:clear > /dev/null 2>&1
ok "Caches cleared"

# ── 6. Run full system check ─────────────────────────────────────
step "Running system diagnostic..."
if php artisan list | grep -q "learnify:check"; then
  php artisan learnify:check
else
  warn "learnify:check command not found — copy app/Console/Commands/SystemCheck.php first"
fi

echo ""
echo -e "${GREEN}Done! Restart your server: php artisan serve --port=8001${NC}"
echo ""
