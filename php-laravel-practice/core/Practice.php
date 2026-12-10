<?php

namespace Core;

/** Basic exercises from the original Python files (comparison, a = a + step, while loop). */
class Practice
{
    /** @return array<string, bool> */
    public function compare(int $x, int $y): array
    {
        return [
            "$x == $y (sama dengan)"            => $x == $y,
            "$x != $y (tidak sama dengan)"      => $x != $y,
            "$x < $y (kurang dari)"             => $x < $y,
            "$x <= $y (kurang dari atau sama)"  => $x <= $y,
            "$x > $y (lebih dari)"              => $x > $y,
            "$x >= $y (lebih dari atau sama)"   => $x >= $y,
        ];
    }

    /**
     * a = a + step, repeated $times; the start value is the first element.
     *
     * @return array<int, int>
     *
     * @throws InputError
     */
    public function stepAdd(int $start, int $step, int $times): array
    {
        if ($times < 0 || $times > 50) {
            throw new InputError('practice.bad_repeat');
        }
        $values = [$start];
        $a = $start;
        for ($i = 0; $i < $times; $i++) {
            $a += $step;
            $values[] = $a;
        }

        return $values;
    }

    /**
     * Even numbers from $from to $to with a while loop.
     *
     * @return array<int, int>
     */
    public function evens(int $from, int $to): array
    {
        $out = [];
        $n = ($from & 1) === 0 ? $from : $from + 1;
        while ($n <= $to) {
            $out[] = $n;
            $n += 2;
        }

        return $out;
    }
}
