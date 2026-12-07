<?php

use App\Support\Format;

if (! function_exists('usd')) {
    function usd(float|int|string|null $value): string
    {
        return Format::usd($value);
    }
}

if (! function_exists('iqd')) {
    function iqd(float|int|string|null $value): string
    {
        return Format::iqd($value);
    }
}

if (! function_exists('num')) {
    function num(float|int|string|null $value, int $decimals = 0): string
    {
        return Format::number($value, $decimals);
    }
}

if (! function_exists('month_name')) {
    function month_name(int $month): string
    {
        return Format::month($month);
    }
}

if (! function_exists('signed_usd')) {
    function signed_usd(float|int|string|null $value): string
    {
        $value = (float) $value;

        return ($value > 0 ? '+' : ($value < 0 ? '−' : '')).Format::usd(abs($value));
    }
}
