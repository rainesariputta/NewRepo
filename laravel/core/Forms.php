<?php

namespace Core;

use DateTimeImmutable;
use DateTimeZone;

/**
 * Page logic: turns raw request values into data for the views.
 * Each method takes raw request values and returns a view-model array,
 * so the views only have to render it.
 */
final class Forms
{
    /**
     * Receipt page. Pass null when the form was not submitted yet.
     *
     * @return array{submitted: bool, rows: array, errors: array<string, string>, result: ?array}
     */
    public static function receipt(mixed $rows): array
    {
        $submitted = is_array($rows);
        $rows = $submitted ? $rows : [];
        $max = Settings::MAX_ITEMS;
        $items = [];
        $errors = [];

        foreach ($rows as $i => $row) {
            if (! is_array($row)) {
                continue;
            }
            $name = Input::text($row['name'] ?? '');
            $priceRaw = Input::text($row['price'] ?? '');
            $qtyRaw = Input::text($row['quantity'] ?? '');

            if ($name === '' && $priceRaw === '') {
                continue; // blank row is ignored
            }
            if ((int) $i >= $max) {
                $errors['general'] = Messages::get('receipt.too_many', [$max]);
                continue;
            }

            $ok = true;
            if ($name === '' || mb_strlen($name) > 100) {
                $errors["$i.name"] = Messages::get('receipt.bad_name');
                $ok = false;
            }
            $price = Input::int($priceRaw, 1, 100000000);
            if ($price === null) {
                $errors["$i.price"] = Messages::get('receipt.bad_price');
                $ok = false;
            }
            $quantity = $qtyRaw === '' ? 1 : Input::int($qtyRaw, 1, 999);
            if ($quantity === null) {
                $errors["$i.quantity"] = Messages::get('receipt.bad_quantity');
                $ok = false;
            }
            if ($ok) {
                $items[] = ['name' => $name, 'price' => $price, 'quantity' => $quantity];
            }
        }

        $result = null;
        if ($submitted && ! $errors) {
            try {
                $result = (new ReceiptCalculator())->calculate($items);
            } catch (InputError $e) {
                $errors['general'] = Messages::fromError($e);
            }
        }

        return ['submitted' => $submitted, 'rows' => $rows, 'errors' => $errors, 'result' => $result];
    }

    /**
     * Hotel page. analysis stays null until both money and nights are given.
     *
     * @return array{money: string, nights: string, errors: array<string, string>, rooms: array, analysis: ?array}
     */
    public static function hotel(mixed $money, mixed $nights): array
    {
        $moneyRaw = Input::text($money);
        $nightsRaw = Input::text($nights);
        $errors = [];
        $analysis = null;

        if ($moneyRaw !== '' || $nightsRaw !== '') {
            $m = Input::int($moneyRaw, 0, PHP_INT_MAX);
            $n = Input::int($nightsRaw, 1, Settings::MAX_NIGHTS);
            if ($m === null) {
                $errors['money'] = Messages::get('hotel.bad_money');
            }
            if ($n === null) {
                $errors['nights'] = Messages::get('hotel.bad_nights', [Settings::MAX_NIGHTS]);
            }
            if (! $errors) {
                $analysis = (new HotelCalculator())->analyze(Settings::rooms(), $m, $n);
            }
        }

        return [
            'money' => $moneyRaw, 'nights' => $nightsRaw, 'errors' => $errors,
            'rooms' => array_reverse(Settings::rooms()), 'analysis' => $analysis,
        ];
    }

    /**
     * Odd/even page with three independent sections.
     *
     * @param  array<string, mixed>  $q  query parameters
     */
    public static function numbers(array $q, ?DateTimeImmutable $today = null): array
    {
        $tools = new NumberTools();
        $zone = new DateTimeZone(Settings::TIMEZONE);
        $today ??= new DateTimeImmutable('now', $zone);
        $errors = [];

        // 1. one number
        $numberRaw = Input::text($q['number'] ?? '');
        $single = null;
        if ($numberRaw !== '') {
            $n = Input::int($numberRaw, -1000000000, 1000000000);
            if ($n === null) {
                $errors['number'] = Messages::get('number.bad_number');
            } else {
                $single = ['number' => $n, 'parity' => $tools->parity($n)];
            }
        }

        // 2. range split
        $fromRaw = Input::text($q['from'] ?? '');
        $toRaw = Input::text($q['to'] ?? '');
        $range = null;
        if ($fromRaw !== '' || $toRaw !== '') {
            $from = Input::int($fromRaw, -100000, 100000);
            $to = Input::int($toRaw, -100000, 100000);
            if ($from === null || $to === null) {
                $errors['range'] = Messages::get('number.bad_range');
            } else {
                try {
                    $range = $tools->splitRange($from, $to);
                } catch (InputError $e) {
                    $errors['range'] = Messages::fromError($e);
                }
            }
        }

        // 3. plate vs date
        $plateRaw = Input::text($q['plate'] ?? '');
        $dateRaw = Input::text($q['date'] ?? '');
        $plate = null;
        if ($plateRaw !== '') {
            $date = $dateRaw === '' ? $today : DateTimeImmutable::createFromFormat('!Y-m-d', $dateRaw, $zone);
            if ($date === false || ($dateRaw !== '' && $date->format('Y-m-d') !== $dateRaw)) {
                $errors['plate'] = Messages::get('plate.bad_date');
            } else {
                try {
                    $plate = $tools->checkPlate($plateRaw, $date) + ['date_label' => $date->format('d/m/Y')];
                } catch (InputError $e) {
                    $errors['plate'] = Messages::fromError($e);
                }
            }
        }

        return [
            'errors' => $errors,
            'number' => $numberRaw, 'single' => $single,
            'from' => $fromRaw, 'to' => $toRaw, 'range' => $range,
            'plateText' => $plateRaw, 'date' => $dateRaw !== '' ? $dateRaw : $today->format('Y-m-d'), 'plate' => $plate,
        ];
    }

    /** Practice page with defaults taken from the original Python files. */
    public static function practice(array $q): array
    {
        $p = new Practice();
        $v = fn (string $k, int $min, int $max, int $default) => Input::int($q[$k] ?? '', $min, $max) ?? $default;

        $x = $v('x', -1000000, 1000000, 10);
        $y = $v('y', -1000000, 1000000, 10);
        $start = $v('start', -1000, 1000, 10);
        $step = $v('step', -1000, 1000, 1);
        $times = $v('times', 0, 50, 3);
        $from = $v('from', 0, 1000, 2);
        $to = $v('to', 0, 1000, 20);

        return [
            'values'  => compact('x', 'y', 'start', 'step', 'times', 'from', 'to'),
            'compare' => $p->compare($x, $y),
            'steps'   => $p->stepAdd($start, $step, $times),
            'evens'   => $p->evens($from, $to),
        ];
    }
}
