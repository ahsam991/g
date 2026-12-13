#!/usr/bin/env bash
# Builds deploy/hostinger_upload_final.zip: the whole site, ready to upload
# with hPanel's File Manager. No SSH, Composer or npm needed on the server.
#
#   bash scripts/make-hostinger-sql.sh     # once, to generate the database dump
#   bash scripts/make-hostinger-package.sh
#
# The zip contains vendor/ (production packages only), the built assets,
# a root .htaccess, and a .env with a fresh APP_KEY. It holds that key,
# so keep the zip private and never commit it.
#
# Works in a git checkout and in an unzipped copy. Fails loudly, rather than
# shipping a partial package, when the assets or the database dump are missing.
set -euo pipefail
cd "$(dirname "$0")/.."

OUT="deploy"
STAGE="$(mktemp -d)"
APP="$STAGE/site"
trap 'rm -rf "$STAGE"' EXIT
mkdir -p "$APP" "$OUT"

# Paths that never go to the server.
EXCLUDE='^(tests/|docs/|scripts/|\.claude/|\.github/|graphify-out/|deploy/|node_modules/|vendor/|storage/|CLAUDE\.md|PRODUCTION-PROJECT-PLAN|phpunit\.xml|database/database\.sqlite|\.env$|\.env\.example|\.env\.hostinger\.example|\.editorconfig|\.gitattributes|package(-lock)?\.json|vite\.config\.js|tailwind\.config\.js|postcss\.config\.js|resources/(css|js)/|\.git/)'

echo "1/6 Building production assets"
if command -v npm >/dev/null; then
  npm ci --no-audit --no-fund --silent
  npm run build --silent
else
  echo "   npm is not installed here, so the committed public/build is used as it is."
fi
[ -f public/build/manifest.json ] || { echo "public/build/manifest.json is missing. Build the assets first." >&2; exit 1; }

echo "2/6 Copying project files"
if git rev-parse --is-inside-work-tree >/dev/null 2>&1; then
  git ls-files --cached --others --exclude-standard
else
  find . -type f -not -path './.git/*' | sed 's|^\./||'
fi | grep -vE "$EXCLUDE" \
  | while IFS= read -r f; do [ -f "$f" ] && printf '%s\n' "$f"; done > "$STAGE/files.txt"
tar -cf - -T "$STAGE/files.txt" | (cd "$APP" && tar -xf -)

echo "3/6 Installing production PHP packages"
composer install --working-dir="$APP" --no-dev --prefer-dist --optimize-autoloader --no-interaction --no-progress --quiet
# Strip git history and build-only files that the site never reads (keeps the zip small).
find "$APP/vendor" -type d -name .git -prune -exec rm -rf {} +
rm -f "$APP/vendor/laravel/framework/bin/splitsh-lite"

echo "4/6 Clearing caches built on this machine"
rm -f "$APP"/bootstrap/cache/*.php
mkdir -p "$APP"/storage/{app/public,app/private,framework/cache/data,framework/sessions,framework/views,logs}

echo "5/6 Writing .env with a new APP_KEY"
KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
sed "s|^APP_KEY=.*|APP_KEY=$KEY|" .env.hostinger.example > "$APP/.env"

echo "6/6 Zipping"
# The database dump is required. Without it the package is not deployable, so stop here.
[ -f "$OUT/hostinger_upload_final.sql" ] || {
  echo "deploy/hostinger_upload_final.sql is missing. Run: bash scripts/make-hostinger-sql.sh" >&2
  exit 1
}
rm -f "$OUT/hostinger_upload_final.zip"
(cd "$APP" && zip -qr -X "$OLDPWD/$OUT/hostinger_upload_final.zip" .)

echo
echo "Done: $OUT/hostinger_upload_final.zip ($(du -h "$OUT/hostinger_upload_final.zip" | cut -f1))"
echo "Upload it with the database dump $OUT/hostinger_upload_final.sql, then follow docs/DEPLOY-HOSTINGER-NO-SSH.md"
