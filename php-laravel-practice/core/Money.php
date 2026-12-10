<?php

namespace Core;

final class Money
{
    /** 1500000 -> "Rp1.500.000" */
    public static function format(int $amount): string
    {
        return ($amount < 0 ? '-' : '') . 'Rp' . number_format(abs($amount), 0, ',', '.');
    }
}
