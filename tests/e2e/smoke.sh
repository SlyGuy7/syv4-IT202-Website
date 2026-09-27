#!/usr/bin/env bash
# End-to-end check of a running site over HTTP: sign in, create/edit/export/delete, security basics.
# Usage: tests/e2e/smoke.sh [base-url]   (default http://localhost:8080)
# Needs the demo account from database/seed.sql.
set -euo pipefail

BASE="${1:-http://localhost:8080}"
JAR="$(mktemp)"
BODY="$(mktemp)"
trap 'rm -f "$JAR" "$BODY"' EXIT
PASSED=0

# Unique ids per run so the test can be repeated against the same database.
RUN=$(( (RANDOM << 15 | RANDOM) % 90000 + 10000 ))
CAT=$((100000 + RUN))
PROD=$((200000 + RUN))
CATCODE="SMK$RUN"
CODE="P$RUN"

fail() {
  echo "FAIL: $*" >&2
  echo "--- last response: title, alerts and field errors ---" >&2
  grep -oE '<title>[^<]*|alert--[a-z]+" role="[a-z]+">|<span>[^<]*</span>|field__error" id="[A-Za-z_]+-error">[^<]*' "$BODY" >&2 || head -c 600 "$BODY" >&2
  exit 1
}
pass() { PASSED=$((PASSED + 1)); echo "ok   $*"; }

# request METHOD PATH [curl args...] -> prints "status location", body saved to $BODY
request() {
  local method="$1" path="$2"; shift 2
  curl -s -o "$BODY" -b "$JAR" -c "$JAR" -X "$method" -w '%{http_code} %{redirect_url}' "$@" "$BASE$path"
}
expect() { # expect "<status> <location-suffix?>" actual description
  local want="$1" got="$2" what="$3"
  local want_status="${want%% *}" want_loc="${want#* }"
  [ "$want_loc" = "$want" ] && want_loc=""
  [ "${got%% *}" = "$want_status" ] || fail "$what: expected HTTP $want_status, got '${got}'"
  if [ -n "$want_loc" ]; then
    case "${got#* }" in *"$want_loc") ;; *) fail "$what: expected redirect to $want_loc, got '${got#* }'";; esac
  fi
  pass "$what"
}
contains() { grep -q -- "$1" "$BODY" || fail "$2: response did not contain '$1'"; pass "$2"; }
token() { grep -o 'name="_token" value="[a-f0-9]*"' "$BODY" | head -n1 | sed 's/.*value="\([a-f0-9]*\)"/\1/'; }

# --- Public ---
expect 200 "$(request GET /health)" "health check"
contains "ok" "health check body"
expect "303 /login" "$(request GET /)" "dashboard requires sign-in"
expect 401 "$(request GET /api/stats)" "API requires sign-in"
expect 200 "$(request GET /login)" "sign-in page loads"
headers="$(curl -s -D - -o /dev/null "$BASE/login")"
echo "$headers" | grep -qi "content-security-policy: default-src 'self'" || fail "CSP header missing"
echo "$headers" | grep -qi "x-frame-options: DENY" || fail "X-Frame-Options header missing"
pass "security headers present"
TOKEN="$(token)"; [ -n "$TOKEN" ] || fail "no CSRF token on sign-in page"

# --- Sign in ---
expect "303 /login" "$(request POST /login --data-urlencode email=demo@culinaryknives.com --data-urlencode password=sharpknives)" "form without CSRF token is rejected"
request GET /login >/dev/null; TOKEN="$(token)"
expect 422 "$(request POST /login --data-urlencode "_token=$TOKEN" --data-urlencode email=demo@culinaryknives.com --data-urlencode password=wrong-password)" "wrong password is refused"
contains "don’t match" "wrong password shows an error"
expect "303 /" "$(request POST /login --data-urlencode "_token=$TOKEN" --data-urlencode email=demo@culinaryknives.com --data-urlencode password=sharpknives)" "demo account signs in"
expect 200 "$(request GET /)" "dashboard loads"
contains "Inventory by category" "dashboard shows category breakdown"
TOKEN="$(token)"; [ -n "$TOKEN" ] || fail "no CSRF token on dashboard"

expect 200 "$(request GET /api/stats)" "live stats API"
grep -q '"products":[0-9]' "$BODY" || fail "stats JSON missing product count"; pass "stats JSON has totals"

expect 200 "$(request GET '/products?q=chef&sort=price&dir=desc')" "product search"
contains "Chef" "search finds chef's knives"
expect 200 "$(request GET "/products?sort=nonsense%27%3BDROP%20TABLE%20x&dir=sideways")" "unknown sort values are ignored"
expect 200 "$(request GET /categories)" "category list"

# --- Create, edit, export, delete ---
expect 422 "$(request POST /categories --data-urlencode "_token=$TOKEN" --data-urlencode CategoryID=abc --data-urlencode CategoryCode= --data-urlencode CategoryName= --data-urlencode AisleNumber=1)" "invalid category is rejected"
contains "Code is required" "category validation message"
expect "303 /categories/$CAT" "$(request POST /categories --data-urlencode "_token=$TOKEN" --data-urlencode CategoryID=$CAT --data-urlencode "CategoryCode=${CATCODE,,}" --data-urlencode "CategoryName=Smoke Test Knives" --data-urlencode AisleNumber=9)" "create category"
expect 200 "$(request GET /categories/$CAT)" "view new category"
contains "Smoke Test Knives" "category name shown"
contains "$CATCODE" "category code upper-cased"

expect "303 /products/$PROD" "$(request POST /products --data-urlencode "_token=$TOKEN" --data-urlencode ProductID=$PROD --data-urlencode ProductCode=$CODE \
  --data-urlencode "ProductName=<script>alert(1)</script> Test Knife" --data-urlencode "Description=Created by the smoke test." \
  --data-urlencode "BladeMaterial=Test Steel" --data-urlencode CategoryID=$CAT --data-urlencode 'WholesalePrice=$10.00' --data-urlencode ListPrice=25)" "create product"
expect 200 "$(request GET /products/$PROD)" "view new product"
contains "&lt;script&gt;alert(1)&lt;/script&gt; Test Knife" "product name is HTML-escaped"
grep -q "<script>alert(1)" "$BODY" && fail "unescaped script tag in page"
contains "60.0%" "margin is calculated"

expect 422 "$(request POST /products --data-urlencode "_token=$TOKEN" --data-urlencode ProductID=$((PROD + 1)) --data-urlencode ProductCode=$CODE \
  --data-urlencode "ProductName=Duplicate" --data-urlencode "Description=x" --data-urlencode "BladeMaterial=x" --data-urlencode CategoryID=$CAT \
  --data-urlencode WholesalePrice=1 --data-urlencode ListPrice=2)" "duplicate product code is rejected"
contains "already uses this code" "duplicate code message"

expect "303 /categories/$CAT" "$(request POST /categories/$CAT/delete --data-urlencode "_token=$TOKEN")" "category with products can't be deleted"
expect 200 "$(request GET /categories/$CAT)" "category still exists"
contains "still has 1 product" "explains why delete was blocked"

expect "303 /products/$PROD" "$(request POST /products/$PROD --data-urlencode "_token=$TOKEN" --data-urlencode ProductCode=$CODE \
  --data-urlencode "ProductName=Smoke Test Knife" --data-urlencode "Description=Edited." --data-urlencode "BladeMaterial=Test Steel" \
  --data-urlencode CategoryID=$CAT --data-urlencode WholesalePrice=10 --data-urlencode ListPrice=8)" "edit product"
expect 200 "$(request GET /products/$PROD)" "view edited product"
contains "below its wholesale cost" "below-cost warning shown"

expect 200 "$(request GET "/products/export.csv?category=$CAT")" "CSV export"
contains "$CODE" "CSV contains the product"
curl -s -D - -o /dev/null -b "$JAR" "$BASE/products/export.csv" | grep -qi "content-type: text/csv" || fail "CSV content type"
pass "CSV content type"

expect "303 /products" "$(request POST /products/$PROD/delete --data-urlencode "_token=$TOKEN")" "delete product"
expect 404 "$(request GET /products/$PROD)" "deleted product is gone"
expect "303 /categories" "$(request POST /categories/$CAT/delete --data-urlencode "_token=$TOKEN")" "delete empty category"
expect 404 "$(request GET /categories/$CAT)" "deleted category is gone"

# --- Routing and sign-out ---
expect 404 "$(request GET /no-such-page)" "unknown page is a 404"
expect 200 "$(request GET '/index.php?content=../../etc/passwd')" "old ?content= parameter is ignored"
grep -q "root:" "$BODY" && fail "file contents leaked through ?content="
contains "Inventory by category" "?content= just shows the dashboard"
expect 405 "$(request GET /logout)" "sign-out needs POST"
expect "303 /login" "$(request POST /logout --data-urlencode "_token=$TOKEN")" "sign out"
expect "303 /login" "$(request GET /products)" "signed out users are sent to sign-in"

echo "All $PASSED checks passed against $BASE"
