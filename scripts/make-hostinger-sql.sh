#!/usr/bin/env bash
# Generates deploy/hostinger_upload_final.sql: the migrated schema plus base data,
# with the production admin account (random password, printed once, must change at sign-in).
#
#   bash scripts/make-hostinger-sql.sh
#
# Needs a local MySQL server, the mysql and mysqldump client tools, and vendor/ installed.
# It builds a throwaway database called gconsultancy_hostinger_build and drops it afterwards.
# The dump has no test or demo accounts: those are never shipped.
set -euo pipefail
cd "$(dirname "$0")/.."

DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-3307}"
DB_USER="${DB_USERNAME:-root}"
DB_PASS="${DB_PASSWORD:-}"
BUILD_DB="gconsultancy_hostinger_build"
OUT="deploy/hostinger_upload_final.sql"

for tool in mysql mysqldump php; do
  command -v "$tool" >/dev/null || { echo "Missing $tool. Install it, then run this again." >&2; exit 1; }
done
[ -f vendor/autoload.php ] || { echo "vendor/ is missing. Run: composer install" >&2; exit 1; }

export MYSQL_PWD="$DB_PASS"
MYSQL=(mysql -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER")
DUMP=(mysqldump -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER" --no-tablespaces --single-transaction --routines=false --triggers=false)

cleanup() { "${MYSQL[@]}" -e "DROP DATABASE IF EXISTS \`$BUILD_DB\`" 2>/dev/null || true; }
trap cleanup EXIT

echo "1/3 Building a clean schema in $BUILD_DB"
"${MYSQL[@]}" -e "DROP DATABASE IF EXISTS \`$BUILD_DB\`; CREATE DATABASE \`$BUILD_DB\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

echo "2/3 Migrating and seeding in production mode"
# Production mode seeds ProductionSeeder only: no default or demo accounts.
APP_ENV=production DB_DATABASE="$BUILD_DB" DB_HOST="$DB_HOST" DB_PORT="$DB_PORT" DB_USERNAME="$DB_USER" DB_PASSWORD="$DB_PASS" \
  php artisan migrate:fresh --seed --force

echo "3/3 Dumping to $OUT"
mkdir -p deploy
{
  echo "-- Global Consultancy CRM, generated $(date -u +%Y-%m-%dT%H:%M:%SZ). Import into an empty database in phpMyAdmin."
  echo "SET NAMES utf8mb4;"
  "${DUMP[@]}" "$BUILD_DB"
} > "$OUT.tmp"
mv "$OUT.tmp" "$OUT"

echo "Done: $OUT ($(du -h "$OUT" | cut -f1)). Keep it private: it contains the admin password hash."
