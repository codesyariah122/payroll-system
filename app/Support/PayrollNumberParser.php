<?php

namespace App\Support;

class PayrollNumberParser
{
    public static function parse(mixed $value): float
    {
        if ($value === null || $value === '') {
            return 0.0;
        }

        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        $raw = trim((string) $value);
        $isNegative = str_starts_with($raw, '-') || (str_starts_with($raw, '(') && str_ends_with($raw, ')'));
        $number = preg_replace('/[^0-9,.]/', '', $raw);

        if ($number === '') {
            return 0.0;
        }

        $hasDot = str_contains($number, '.');
        $hasComma = str_contains($number, ',');

        if ($hasDot && $hasComma) {
            // When both separators appear, the last one is the decimal marker.
            if (strrpos($number, '.') > strrpos($number, ',')) {
                $number = str_replace(',', '', $number);
            } else {
                $number = str_replace('.', '', $number);
                $number = str_replace(',', '.', $number);
            }
        } elseif ($hasDot) {
            // Indonesian payroll amounts use dots as thousands separators,
            // including values such as "980.000" that PHP considers numeric.
            if (preg_match('/^\d{1,3}(?:\.\d{3})+$/', $number)) {
                $number = str_replace('.', '', $number);
            }
        } elseif ($hasComma) {
            if (preg_match('/^\d{1,3}(?:,\d{3})+$/', $number)) {
                $number = str_replace(',', '', $number);
            } else {
                $number = str_replace(',', '.', $number);
            }
        }

        $parsed = is_numeric($number) ? (float) $number : 0.0;

        return $isNegative ? -$parsed : $parsed;
    }
}
