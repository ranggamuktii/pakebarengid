<?php

namespace App\Support;

class LocaleHelper
{
    /**
     * Convert duration units from English/various inputs to Indonesian labels.
     */
    public static function durationUnit(?string $unit, bool $capitalize = true): string
    {
        if (! $unit) {
            return '-';
        }

        $map = [
            'day' => 'Hari',
            'days' => 'Hari',
            'hari' => 'Hari',
            'week' => 'Minggu',
            'weeks' => 'Minggu',
            'minggu' => 'Minggu',
            'month' => 'Bulan',
            'months' => 'Bulan',
            'bulan' => 'Bulan',
            'year' => 'Tahun',
            'years' => 'Tahun',
            'tahun' => 'Tahun',
        ];

        $key = strtolower(trim($unit));
        $value = $map[$key] ?? ucfirst($key);

        return $capitalize ? $value : strtolower($value);
    }
}
