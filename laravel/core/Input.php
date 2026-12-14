<?php

namespace Core;

/** Safe readers for raw request values. */
final class Input
{
    /** Whole number inside [min, max], or null when invalid. Spaces are trimmed. */
    public static function int(mixed $value, int $min, int $max): ?int
    {
        if (! is_string($value) && ! is_int($value)) {
            return null;
        }
        $value = trim((string) $value);
        if (! preg_match('/^-?\d{1,15}$/', $value)) {
            return null;
        }
        $n = (int) $value;

        return ($n >= $min && $n <= $max) ? $n : null;
    }

    public static function text(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
