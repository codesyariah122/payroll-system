<?php

namespace App\Support;

class PayrollPeriod
{
    /** Sort by the end of Indonesian payroll ranges, rather than their labels. */
    public static function sortKey(string $period, ?string $fallback = null): string
    {
        $months = array_flip(['januari', 'februari', 'maret', 'april', 'mei', 'juni', 'juli', 'agustus', 'september', 'oktober', 'november', 'desember']);
        if (preg_match_all('/(?:(\d{1,2})\s+)?('.implode('|', array_keys($months)).')\s+(\d{4})/iu', $period, $matches, PREG_SET_ORDER)) {
            $end = end($matches);

            return sprintf('%04d-%02d-%02d', $end[3], $months[mb_strtolower($end[2])] + 1, $end[1] !== '' ? $end[1] : 1);
        }

        return $fallback ?? '';
    }
}
