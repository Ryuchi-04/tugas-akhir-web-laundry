<?php

namespace App\Support;

/**
 * Helper format tampilan angka, dipakai di seluruh view.
 */
class Format
{
    /** 12500 -> "Rp 12.500" */
    public static function rupiah(int|float|string|null $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }

    /** 2.50 -> "2,5" ; 3.00 -> "3" */
    public static function qty(int|float|string|null $value): string
    {
        return rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ',');
    }
}
