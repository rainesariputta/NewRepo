#!/usr/bin/env bash
# Builds the Laravel version: creates a fresh Laravel app, drops this overlay and
# the shared core into it, migrates, and runs the tests.
#   bash laravel/install.sh            -> creates ./laravel-app next to this folder
#   bash laravel/install.sh /some/dir  -> creates it somewhere else
set -euo pipefail

HERE="$(cd "$(dirname "$0")" && pwd)"
ROOT="$(dirname "$HERE")"
DEST="${1:-$ROOT/laravel-app}"

command -v php >/dev/null      || { echo "PHP is not installed"; exit 1; }
command -v composer >/dev/null || { echo "Composer is not installed"; exit 1; }

if [ ! -f "$DEST/artisan" ]; then
    composer create-project laravel/laravel "$DEST" --no-interaction
fi

cp -r "$HERE"/{app,database,resources,routes,tests} "$DEST"/
rm -rf "$DEST/core" && cp -r "$ROOT/core" "$DEST/core" && rm -f "$DEST/core/autoload.php"
cp "$ROOT/plain/public/style.css" "$DEST/public/style.css"

cd "$DEST"

# Register the Core\ namespace (shared logic) in composer.json
php -r '$f = "composer.json"; $j = json_decode(file_get_contents($f), true);
        $j["autoload"]["psr-4"]["Core\\"] = "core/";
        file_put_contents($f, json_encode($j, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");'
composer dump-autoload

[ -f .env ] || cp .env.example .env
grep -q '^APP_KEY=.\+' .env || php artisan key:generate
mkdir -p database && touch database/database.sqlite
php artisan migrate --force
php artisan test || echo "Some tests failed - please send the output."

echo
echo "Done. Start it with:  cd \"$DEST\" && php artisan serve"
