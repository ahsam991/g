#!/usr/bin/env bash
# Builds deploy/hostinger_upload_final.zip: the whole site, ready to upload
# with hPanel's File Manager. No SSH, Composer or npm needed on the server.
#
#   bash scripts/make-hostinger-package.sh
#
# The zip contains vendor/ (production packages only), the built assets,
# a root .htaccess, and a .env with a fresh APP_KEY. It holds that key,
# so keep the zip private and never commit it.
set -euo pipefail
cd "$(dirname "$0")/.."

OUT="deploy"
STAGE="$(mktemp -d)"
APP="$STAGE/site"
trap 'rm -rf "$STAGE"' EXIT
mkdir -p "$APP" "$OUT"

echo "1/5 Copying project files (tracked and new, never ignored ones)"
git ls-files --cached --others --exclude-standard \
  | grep -vE '^(tests/|docs/|scripts/|\.claude/|\.github/|graphify-out/|CLAUDE\.md|PRODUCTION-PROJECT-PLAN|phpunit\.xml|database/database\.sqlite|\.env\.example|\.editorconfig|\.gitattributes|package(-lock)?\.json|vite\.config\.js|tailwind\.config\.js|postcss\.config\.js|resources/(css|js)/)' \
  | while IFS= read -r f; do [ -f "$f" ] && printf '%s\n' "$f"; done > "$STAGE/files.txt"
tar -cf - -T "$STAGE/files.txt" | (cd "$APP" && tar -xf -)

echo "2/5 Installing production PHP packages"
composer install --working-dir="$APP" --no-dev --optimize-autoloader --no-interaction --no-progress --quiet

echo "3/5 Clearing caches built on this machine"
rm -f "$APP"/bootstrap/cache/*.php
mkdir -p "$APP"/storage/{app/public,app/private,framework/cache/data,framework/sessions,framework/views,logs}

echo "4/5 Writing .env with a new APP_KEY"
KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
sed "s|^APP_KEY=.*|APP_KEY=$KEY|" .env.hostinger.example > "$APP/.env"

echo "5/5 Zipping"
rm -f "$OUT/hostinger_upload_final.zip"
(cd "$APP" && zip -qr -X "$OLDPWD/$OUT/hostinger_upload_final.zip" .)
for f in database/hostinger_upload_final.sql database/hostinger_test_accounts.sql; do
  [ -f "$f" ] && cp "$f" "$OUT/"
done

echo
echo "Done: $OUT/hostinger_upload_final.zip ($(du -h "$OUT/hostinger_upload_final.zip" | cut -f1))"
echo "Next: follow docs/DEPLOY-HOSTINGER-NO-SSH.md"
