<?php

if (! function_exists('calc_rp')) {
    function calc_rp($value, int $decimals = 0): string
    {
        return 'Rp ' . number_format((float) $value, $decimals, ',', '.');
    }
}

if (! function_exists('calc_num')) {
    function calc_num($value, int $decimals = 2): string
    {
        return number_format((float) $value, $decimals, ',', '.');
    }
}
