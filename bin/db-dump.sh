#!/usr/bin/env bash
# Snapshot the local database to ./db/ — which is gitignored on purpose.
# A WordPress dump contains wp_users password hashes, email addresses and auth
# salts, and this repo is public. Never commit the output of this script.
set -euo pipefail
REPO="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
source "$REPO/bin/local-env.sh"
mkdir -p "$REPO/db"
OUT="$REPO/db/local-$(date +%Y%m%d-%H%M%S).sql"
wp --path="$WP_ROOT" db export "$OUT" --add-drop-table
echo "Wrote $OUT  ($(du -h "$OUT" | cut -f1))"
echo "Reminder: ./db/ is gitignored. Keep it that way."
