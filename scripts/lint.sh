#!/usr/bin/env bash
set -euo pipefail

# Static lint for custom code only (skips vendor wp-content/themes/travelfic).
ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
FAIL=0

if command -v php >/dev/null 2>&1; then
  echo "Running php -l..."
  while IFS= read -r -d '' file; do
    if ! php -l "$file" >/dev/null; then
      echo "PHP LINT FAIL: $file" >&2
      FAIL=1
    fi
  done < <(find "$ROOT_DIR/wp-content/mu-plugins" "$ROOT_DIR/wp-content/themes/ota-travelfic-child" "$ROOT_DIR/wp-content/themes/ota-headless-blank" "$ROOT_DIR/wp-content/plugins/ota-core" -type f -name '*.php' -print0 2>/dev/null)
else
  echo "WARN: php not found; skipping php -l." >&2
fi

if command -v node >/dev/null 2>&1; then
  echo "Running node --check..."
  while IFS= read -r -d '' js; do
    if ! node --check "$js"; then
      echo "JS LINT FAIL: $js" >&2
      FAIL=1
    fi
  done < <(find "$ROOT_DIR/wp-content/themes/ota-travelfic-child" "$ROOT_DIR/wp-content/plugins/ota-core" -type f -name '*.js' -print0 2>/dev/null)
else
  echo "WARN: node not found; skipping node --check." >&2
fi

echo "Scanning for forbidden debug / unsafe patterns..."
if grep -rnE '\b(var_dump|print_r)\s*\(' "$ROOT_DIR/wp-content/mu-plugins" "$ROOT_DIR/wp-content/themes/ota-travelfic-child" "$ROOT_DIR/wp-content/plugins/ota-core" 2>/dev/null; then
  echo "FAIL: Forbidden debug call found." >&2
  FAIL=1
fi

exit "$FAIL"
