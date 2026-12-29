#!/usr/bin/env bash
set -euo pipefail

# REST, privacy, cache-header, and sitemap smoke tests (run after M4/M5/M8 are booted).
BASE_URL="${1:-http://localhost:8080}"
FAIL=0

check_status() {
  local label="$1" expected="$2" method="$3" url="$4" body="${5:-}"
  local code
  if [[ -n "$body" ]]; then
    code=$(curl -s -o /dev/null -w '%{http_code}' -X "$method" -H 'Content-Type: application/json' -d "$body" "$url")
  else
    code=$(curl -s -o /dev/null -w '%{http_code}' -X "$method" "$url")
  fi
  if [[ "$code" == "$expected" ]]; then
    echo "PASS [$code] $label"
  else
    echo "FAIL [got $code, expected $expected] $label ($url)" >&2
    FAIL=1
  fi
}

check_status "Health endpoint" 200 GET "$BASE_URL/wp-json/ota/v1/health"
check_status "FX rates" 200 GET "$BASE_URL/wp-json/ota/v1/fx/rates?base=INR"
check_status "Autocomplete DEL" 200 GET "$BASE_URL/wp-json/ota/v1/locations/autocomplete?q=del"
check_status "Offers list" 200 GET "$BASE_URL/wp-json/ota/v1/offers"
check_status "Non-public ota_review REST blocked" 404 GET "$BASE_URL/wp-json/wp/v2/ota_review"
check_status "Revalidate rejects unsigned request" 401 POST "$BASE_URL/wp-json/ota/v1/cms/revalidate" '{"tags":["deal:*"]}'
check_status "CMS compose" 200 GET "$BASE_URL/wp-json/ota/v1/cms/compose?zone=home-featured&sources=wordpress"
check_status "Sitemap index" 200 GET "$BASE_URL/sitemap_index.xml"

for p in /checkout /booking-confirmation /my-trips; do
  hdr=$(curl -s -I "$BASE_URL$p" | tr -d '\r')
  if echo "$hdr" | grep -iq 'cache-control:.*no-store'; then
    echo "PASS [no-store] $p"
  else
    echo "FAIL [missing no-store] $p" >&2
    FAIL=1
  fi
done

exit "$FAIL"
