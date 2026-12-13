<?php

use App\Support\Format;
use Illuminate\Support\Carbon;

if (! function_exists('usd')) {
    function usd(float|int|string|null $value): string
    {
        return Format::usd($value);
    }
}

if (! function_exists('lyd')) {
    function lyd(float|int|string|null $value, int $decimals = 2): string
    {
        return Format::lyd($value, $decimals);
    }
}

if (! function_exists('num')) {
    function num(float|int|string|null $value, int $decimals = 0): string
    {
        return Format::number($value, $decimals);
    }
}

if (! function_exists('rate_label')) {
    function rate_label(float|int|string|null $value): string
    {
        return Format::rate($value);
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

if (! function_exists('signed_lyd')) {
    function signed_lyd(float|int|string|null $value): string
    {
        $value = (float) $value;

        return ($value > 0 ? '+' : ($value < 0 ? '−' : '')).Format::lyd(abs($value));
    }
}

if (! function_exists('long_date')) {
    function long_date(?Carbon $date = null): string
    {
        $date = $date ?? now();

        return $date->translatedFormat(app()->getLocale() === 'ar' ? 'l، j F Y' : 'l, j F Y');
    }
}
