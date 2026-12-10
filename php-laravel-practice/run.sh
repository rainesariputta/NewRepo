#!/usr/bin/env bash
# One entry point:
#   bash run.sh test      run the core tests and the plain PHP smoke test
#   bash run.sh plain     start the plain PHP version  -> http://localhost:8000
#   bash run.sh laravel   build (first time) and start the Laravel version -> http://localhost:8001
cd "$(dirname "$0")"

case "${1:-help}" in
  test)
    php tests/run.php && bash tests/smoke.sh
    ;;
  plain)
    echo "Open http://localhost:8000  (Ctrl+C to stop)"
    php -S localhost:8000 -t plain/public
    ;;
  laravel)
    [ -f laravel-app/artisan ] || bash laravel/install.sh
    cd laravel-app && echo "Open http://localhost:8001" && php artisan serve --port=8001
    ;;
  *)
    echo "Usage: bash run.sh [test|plain|laravel]"
    ;;
esac
