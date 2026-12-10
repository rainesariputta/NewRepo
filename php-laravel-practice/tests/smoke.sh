#!/usr/bin/env bash
# Starts the plain PHP server on a spare port and checks every page and key results.
set -u
cd "$(dirname "$0")/.."
PORT=8765
B="http://127.0.0.1:$PORT"
php -S "127.0.0.1:$PORT" -t plain/public >/dev/null 2>&1 &
PID=$!
trap 'kill $PID 2>/dev/null' EXIT
sleep 1

fail=0
check() { # name, url, expected text
  if curl -gs "$B/$2" | grep -qF -- "$3"; then echo "ok    $1"; else echo "FAIL  $1"; fail=1; fi
}
status() { # name, url, expected code
  code=$(curl -gs -o /dev/null -w '%{http_code}' "$B/$2")
  if [ "$code" = "$3" ]; then echo "ok    $1"; else echo "FAIL  $1 (got $code)"; fail=1; fi
}

status "receipt page"      "?page=receipt"  200
status "hotel page"        "?page=hotel"    200
status "numbers page"      "?page=numbers"  200
status "practice page"     "?page=practice" 200
status "unknown page 404"  "?page=nope"     404
check  "receipt total"     "?page=receipt&items[0][name]=TV&items[0][price]=500000&items[0][quantity]=1" "Rp499.500"
check  "receipt error"     "?page=receipt&items[0][name]=A&items[0][price]=abc" "Harga harus angka bulat"
check  "hotel affordable"  "?page=hotel&money=600000&nights=1" "Bisa dipesan"
check  "hotel none"        "?page=hotel&money=1000&nights=1" "Ruangan tidak tersedia"
check  "hotel bad nights"  "?page=hotel&money=1000&nights=0" "jumlah malam yang benar"
check  "odd/even single"   "?page=numbers&number=-7" "Ganjil"
check  "odd/even range"    "?page=numbers&from=1&to=10" "Jumlah ganjil"
check  "plate allowed"     "?page=numbers&plate=B+1234+ABC&date=2026-12-10" "Boleh lewat"
check  "plate not allowed" "?page=numbers&plate=B+1235+ABC&date=2026-12-10" "Tidak boleh lewat"
check  "xss escaped"       "?page=receipt&items[0][name]=%3Cscript%3E&items[0][price]=abc" "&lt;script&gt;"
check  "practice evens"    "?page=practice" "2, 4, 6, 8, 10, 12, 14, 16, 18, 20"

exit $fail
