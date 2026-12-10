# PHP + Laravel Practice

Shopping receipt, hotel booking, odd/even ("ganjil genap") and basic exercises, built from a set of Python
practice files. One shared core, two ways to run it:

| Version | Needs | Start |
|---|---|---|
| **Plain PHP** | PHP 8.1+ only | `bash run.sh plain` |
| **Laravel** (simple MVC, 1 model) | PHP 8.2+, Composer | `bash run.sh laravel` |

The interface text is Indonesian; code, comments and docs are English.

## Try it

```bash
bash run.sh test     # core tests + plain PHP smoke test (no install needed)
bash run.sh plain    # http://localhost:8000
bash run.sh laravel  # first run creates ./laravel-app, then http://localhost:8001
```

Plain PHP results show instantly (every form is a GET request, nothing is stored).
The Laravel version shows the same results and can also save receipts and bookings to a history page.

## What it does

- **Receipt** - up to 6 items, 10% discount when the subtotal is more than Rp100.000, then 11% VAT on the discounted amount.
- **Hotel** - enter money and nights, see which rooms are affordable (and how much is missing for the others).
- **Odd / even** - check one number (negatives work), split a range into odd and even with sums, and check a plate number against a date (simplified traffic rule: odd plate on odd dates, even on even; hours, holidays and exemptions are ignored).
- **Basic exercises** - comparison operators, `a = a + step`, even numbers with a `while` loop.

## Layout

```
core/       shared logic, pure PHP (no framework)
  Settings.php          VAT, discount, rooms ... change numbers here
  ReceiptCalculator.php HotelCalculator.php NumberTools.php Practice.php
  Forms.php             turns raw request values into view data (used by both UIs)
  Messages.php          all Indonesian UI error texts
plain/      plain PHP UI (public/index.php + pages/)
laravel/    Laravel overlay: 1 model (Record), 1 migration, 5 small controllers, Blade views, feature tests
            install.sh builds a fresh Laravel app and applies the overlay
tests/      run.php (core tests, no PHPUnit) and smoke.sh (starts the plain server and checks pages)
run.sh      single entry point
```

Money is always an integer number of rupiah, so there are no floating-point rounding errors.

## Put it on GitHub

```bash
cd php-laravel-practice
git init
git branch -M main
git add .
git status          # check: no .env, no vendor/, no laravel-app/
git commit -m "Initial commit"
git remote add origin https://github.com/YOUR-USERNAME/php-laravel-practice.git
git push -u origin main
```
Create the empty repository on GitHub first (without README/.gitignore). When Git asks for a password, use a personal access token.
