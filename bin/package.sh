#!/usr/bin/env bash
#
# Package the theme as a zip ready to upload in WordPress
# (Appearance > Themes > Add New > Upload Theme).
#
#   npm run package        ->  dist/nutritiono-<version>.zip
#
# 1. Builds the front-end assets (Vite -> public/build).
# 2. Copies the theme into a temporary folder, without dev files.
# 3. Installs production Composer dependencies there (no require-dev),
#    so your local vendor/ is left untouched.
# 4. Zips it with a top-level "nutritiono/" folder, as WordPress expects.

set -euo pipefail

THEME_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
SLUG="$(basename "$THEME_DIR")"
VERSION="$(sed -n 's/^Version:[[:space:]]*//p' "$THEME_DIR/style.css" | head -1 | tr -d '[:space:]')"
VERSION="${VERSION:-dev}"
DIST_DIR="$THEME_DIR/dist"
ZIP_PATH="$DIST_DIR/$SLUG-$VERSION.zip"

STAGING="$(mktemp -d)"
trap 'rm -rf "$STAGING"' EXIT

echo "→ Build des assets (Vite)"
(cd "$THEME_DIR" && npm run build --silent)

if [[ -f "$THEME_DIR/public/hot" ]]; then
    echo "✗ public/hot existe : arrête le serveur 'npm run dev' avant de packager." >&2
    exit 1
fi

echo "→ Copie des fichiers du thème"
rsync -a "$THEME_DIR/" "$STAGING/$SLUG/" \
    --exclude='.git/' \
    --exclude='.github/' \
    --exclude='.claude/' \
    --exclude='node_modules/' \
    --exclude='vendor/' \
    --exclude='dist/' \
    --exclude='bin/' \
    --exclude='public/hot' \
    --exclude='.DS_Store' \
    --exclude='.env' \
    --exclude='.editorconfig' \
    --exclude='.gitignore' \
    --exclude='*.log' \
    --exclude='package.json' \
    --exclude='package-lock.json' \
    --exclude='vite.config.js' \
    --exclude='pint.json'

echo "→ Dépendances Composer de production"
composer install \
    --working-dir="$STAGING/$SLUG" \
    --no-dev \
    --no-scripts \
    --no-interaction \
    --no-progress \
    --prefer-dist \
    --optimize-autoloader \
    --quiet

echo "→ Création du zip"
mkdir -p "$DIST_DIR"
rm -f "$ZIP_PATH"
(cd "$STAGING" && zip -rqX "$ZIP_PATH" "$SLUG")

echo "✓ $ZIP_PATH ($(du -h "$ZIP_PATH" | cut -f1))"
