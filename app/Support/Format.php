<?php

namespace App\Support;

class Format
{
    public const MONTHS = [
        1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل', 5 => 'مايو', 6 => 'يونيو',
        7 => 'يوليو', 8 => 'أغسطس', 9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر',
    ];

    public static function usd(float|int|string|null $value): string
    {
        return number_format((float) $value, 2).'$';
    }

    public static function lyd(float|int|string|null $value, int $decimals = 2): string
    {
        return number_format((float) $value, $decimals).' '.__('د.ل');
    }

    public static function number(float|int|string|null $value, int $decimals = 0): string
    {
        return number_format((float) $value, $decimals);
    }

    public static function rate(float|int|string|null $value): string
    {
        $value = (float) $value;

        return rtrim(rtrim(number_format($value, 4, '.', ','), '0'), '.');
    }

    public static function month(int $month): string
    {
        return __(self::MONTHS[$month] ?? '');
    }

    public static function monthKey(string $key): string
    {
        [$year, $month] = array_pad(explode('-', $key), 2, '1');

        return self::month((int) $month).' '.$year;
    }
}
