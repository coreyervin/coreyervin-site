#!/usr/bin/env bash
# Point the Local by Flywheel install at this repo, so there is only ever one
# directory to work in. Safe to re-run; it is how you reconnect after a fresh
# clone or after Local recreates the site.
#
# Creates:
#   $WP_ROOT/wp-content/themes/coreyervin -> <repo>/coreyervin
#   $WP_ROOT/wp-content/uploads           -> <repo>/uploads
#   $WP_ROOT/wp-content/mu-plugins/site-meta.php -> <repo>/mu-plugins/site-meta.php
set -euo pipefail
REPO="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
source "$REPO/bin/local-env.sh"

link() {
  local target="$1" linkpath="$2"
  if [ -L "$linkpath" ]; then
    rm "$linkpath"
  elif [ -e "$linkpath" ]; then
    local backup="$linkpath.replaced-$(date +%Y%m%d%H%M%S)"
    echo "  existing directory found, moving to: $backup"
    mv "$linkpath" "$backup"
  fi
  ln -s "$target" "$linkpath"
  echo "  $linkpath -> $target"
}

[ -d "$WP_ROOT" ] || { echo "WP root not found: $WP_ROOT" >&2; exit 1; }
echo "Linking repo into Local site at $WP_ROOT"
link "$REPO/coreyervin" "$WP_ROOT/wp-content/themes/coreyervin"
link "$REPO/uploads"    "$WP_ROOT/wp-content/uploads"
mkdir -p "$WP_ROOT/wp-content/mu-plugins"
link "$REPO/mu-plugins/site-meta.php" "$WP_ROOT/wp-content/mu-plugins/site-meta.php"
echo "Done. Visit $SITE_URL"
