<?php

/**
 * Dependency-free tests for the shared core.   Run:  php tests/run.php
 */

declare(strict_types=1);

require dirname(__DIR__) . '/core/autoload.php';

use Core\Forms;
use Core\HotelCalculator;
use Core\Input;
use Core\InputError;
use Core\Money;
use Core\NumberTools;
use Core\Practice;
use Core\ReceiptCalculator;

$total = 0;
$failed = 0;

function check(string $name, callable $fn): void
{
    global $total, $failed;
    $total++;
    try {
        $fn();
    } catch (Throwable $e) {
        $failed++;
        echo "FAIL  {$name}\n      " . $e->getMessage() . "\n";
    }
}

function same(mixed $expected, mixed $actual): void
{
    if ($expected !== $actual) {
        throw new RuntimeException('expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
    }
}

function throwsInput(string $key, callable $fn): void
{
    try {
        $fn();
    } catch (InputError $e) {
        same($key, $e->getMessage());

        return;
    }
    throw new RuntimeException("did not throw {$key}");
}

$item = fn (int $price, int $qty = 1) => ['name' => 'X', 'price' => $price, 'quantity' => $qty];
$receipt = new ReceiptCalculator(11, 10, 100000, 6);

// ---- receipt
check('no discount, VAT 11%', function () use ($receipt, $item) {
    $r = $receipt->calculate([$item(50000)]);
    same([50000, 0, 5500, 55500], [$r['subtotal'], $r['discount'], $r['tax'], $r['total']]);
});
check('exactly at threshold: no discount', fn () => same(0, $receipt->calculate([$item(100000)])['discount']));
check('above threshold: discount then VAT', function () use ($receipt, $item) {
    $r = $receipt->calculate([$item(500000)]);
    same([50000, 450000, 49500, 499500], [$r['discount'], $r['taxable'], $r['tax'], $r['total']]);
});
check('price x quantity', fn () => same(32000, $receipt->calculate([$item(3000, 4), $item(10000, 2)])['subtotal']));
check('VAT rounds to nearest rupiah', fn () => same(1358, $receipt->calculate([$item(12345)])['tax']));
check('6 items ok, 7 rejected', function () use ($receipt, $item) {
    same(6000, $receipt->calculate(array_fill(0, 6, $item(1000)))['subtotal']);
    throwsInput('receipt.too_many', fn () => $receipt->calculate(array_fill(0, 7, $item(1000))));
});
check('empty / zero price rejected', function () use ($receipt, $item) {
    throwsInput('receipt.empty', fn () => $receipt->calculate([]));
    throwsInput('receipt.bad_price', fn () => $receipt->calculate([$item(0)]));
});

// ---- hotel
$rooms = [
    ['id' => 1, 'name' => 'Economy', 'price' => 100000],
    ['id' => 2, 'name' => 'Superior', 'price' => 1000000],
    ['id' => 3, 'name' => 'Suite', 'price' => 10000000],
];
$hotel = new HotelCalculator();
check('hotel total and zero nights', function () use ($hotel) {
    same(300000, $hotel->total(100000, 3));
    throwsInput('hotel.bad_nights', fn () => $hotel->total(100000, 0));
});
check('affordable when money equals total', function () use ($hotel) {
    same(true, $hotel->canAfford(300000, 300000));
    same(false, $hotel->canAfford(299999, 300000));
});
check('analysis sorted by price, flags set', function () use ($hotel, $rooms) {
    $a = $hotel->analyze($rooms, 2000000, 2);
    same(['Suite', 'Superior', 'Economy'], array_column($a, 'name'));
    same([false, true, true], array_column($a, 'affordable'));
    same(-18000000, $a[0]['gap']);
});

// ---- odd / even
$n = new NumberTools();
check('parity incl. zero and negatives', function () use ($n) {
    same('Genap', $n->parity(0));
    same('Ganjil', $n->parity(7));
    same('Ganjil', $n->parity(-7));
    same('Genap', $n->parity(-8));
});
check('split range 1..10', function () use ($n) {
    $r = $n->splitRange(1, 10);
    same([1, 3, 5, 7, 9], $r['odd']);
    same([2, 4, 6, 8, 10], $r['even']);
    same([25, 30], [$r['odd_sum'], $r['even_sum']]);
});
check('range reversed / too big', function () use ($n) {
    throwsInput('number.range_reversed', fn () => $n->splitRange(10, 1));
    throwsInput('number.range_too_big', fn () => $n->splitRange(1, 5000));
});
check('plate B 1234 ABC on the 10th is allowed', function () use ($n) {
    $r = $n->checkPlate('b 1234 abc', new DateTimeImmutable('2026-12-10'));
    same([4, 'Genap', 10, 'Genap', true], [$r['digit'], $r['plate_parity'], $r['day'], $r['date_parity'], $r['allowed']]);
});
check('odd plate on even date is not allowed', fn () => same(false, $n->checkPlate('B 1235 ABC', new DateTimeImmutable('2026-12-10'))['allowed']));
check('plate without digits rejected', fn () => throwsInput('plate.no_digit', fn () => $n->checkPlate('ABC', new DateTimeImmutable())));

// ---- practice
$p = new Practice();
check('compare 10 vs 10', fn () => same([true, false, false, true, false, true], array_values($p->compare(10, 10))));
check('step add (base4)', fn () => same([10, 11, 12, 13], $p->stepAdd(10, 1, 3)));
check('evens 2..20 (base5)', fn () => same([2, 4, 6, 8, 10, 12, 14, 16, 18, 20], $p->evens(2, 20)));
check('evens starting at an odd number', fn () => same([4, 6], $p->evens(3, 6)));

// ---- forms (shared page logic)
check('Forms::receipt not submitted', function () {
    $f = Forms::receipt(null);
    same([false, null, []], [$f['submitted'], $f['result'], $f['errors']]);
});
check('Forms::receipt valid, blank row ignored', function () {
    $f = Forms::receipt([
        0 => ['name' => 'TV', 'price' => '500000', 'quantity' => '1'],
        1 => ['name' => '', 'price' => '', 'quantity' => '1'],
    ]);
    same([], $f['errors']);
    same(499500, $f['result']['total']);
});
check('Forms::receipt errors', function () {
    $f = Forms::receipt([0 => ['name' => 'A', 'price' => 'abc', 'quantity' => '1']]);
    same(true, isset($f['errors']['0.price']));
    same(null, $f['result']);
    same(true, isset(Forms::receipt([0 => ['name' => '', 'price' => '']])['errors']['general']));
});
check('Forms::receipt rejects a 7th row', function () {
    $rows = [];
    for ($i = 0; $i < 7; $i++) {
        $rows[$i] = ['name' => "B$i", 'price' => '1000', 'quantity' => '1'];
    }
    same(true, isset(Forms::receipt($rows)['errors']['general']));
});
check('Forms::hotel', function () {
    same(null, Forms::hotel(null, null)['analysis']);
    same(2, count(array_filter(Forms::hotel('600000', '1')['analysis'], fn ($r) => $r['affordable'])));
    same(true, isset(Forms::hotel('1000', '0')['errors']['nights']));
});
check('Forms::numbers', function () {
    $f = Forms::numbers(['number' => '-7', 'from' => '1', 'to' => '10', 'plate' => 'B 1234 ABC', 'date' => '2026-12-10']);
    same('Ganjil', $f['single']['parity']);
    same(25, $f['range']['odd_sum']);
    same(true, $f['plate']['allowed']);
    same(true, isset(Forms::numbers(['plate' => 'B1', 'date' => '2026-02-31'])['errors']['plate']));
});
check('Forms::practice defaults', fn () => same([2, 4, 6, 8, 10, 12, 14, 16, 18, 20], Forms::practice([])['evens']));

// ---- helpers
check('Input::int', function () {
    same(5, Input::int(' 5 ', 1, 10));
    same(null, Input::int('abc', 1, 10));
    same(null, Input::int('11', 1, 10));
    same(null, Input::int('1.5', 0, 10));
});
check('Money::format', fn () => same('Rp1.500.000', Money::format(1500000)));

echo "\n{$total} tests, {$failed} failed\n";
exit($failed > 0 ? 1 : 0);
