<?php

namespace Core;

use DateTimeInterface;

/** Odd / even ("ganjil genap") helpers. */
class NumberTools
{
    /**
     * "Ganjil" (odd) or "Genap" (even). Uses the last bit so negative numbers
     * work too (in PHP, -3 % 2 is -1, not 1).
     */
    public function parity(int $n): string
    {
        return ($n & 1) === 0 ? 'Genap' : 'Ganjil';
    }

    /**
     * Split from..to into odd and even numbers with the sum of each.
     *
     * @return array{odd: array<int, int>, even: array<int, int>, odd_sum: int, even_sum: int}
     *
     * @throws InputError
     */
    public function splitRange(int $from, int $to, int $maxCount = 1000): array
    {
        if ($from > $to) {
            throw new InputError('number.range_reversed');
        }
        if ($to - $from + 1 > $maxCount) {
            throw new InputError('number.range_too_big', [$maxCount]);
        }

        $odd = [];
        $even = [];
        for ($i = $from; $i <= $to; $i++) {
            if ($this->parity($i) === 'Genap') {
                $even[] = $i;
            } else {
                $odd[] = $i;
            }
        }

        return ['odd' => $odd, 'even' => $even, 'odd_sum' => array_sum($odd), 'even_sum' => array_sum($even)];
    }

    /**
     * Simplified traffic odd-even rule: a plate whose last digit is odd may pass
     * on odd dates, an even one on even dates. Hours, holidays and exempt
     * vehicles are NOT considered.
     *
     * @return array{plate: string, digit: int, plate_parity: string, day: int, date_parity: string, allowed: bool}
     *
     * @throws InputError
     */
    public function checkPlate(string $plate, DateTimeInterface $date): array
    {
        $plate = strtoupper(trim($plate));
        if ($plate === '' || ! preg_match('/\d+/', $plate, $m)) {
            throw new InputError('plate.no_digit');
        }

        $digit = (int) substr($m[0], -1);
        $day = (int) $date->format('j');

        return [
            'plate'        => $plate,
            'digit'        => $digit,
            'plate_parity' => $this->parity($digit),
            'day'          => $day,
            'date_parity'  => $this->parity($day),
            'allowed'      => $this->parity($digit) === $this->parity($day),
        ];
    }
}
