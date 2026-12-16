<?php

if (! function_exists('rupiah')) {
    function rupiah(int $amount, bool $signed = false): string
    {
        $formatted = 'Rp'.number_format(abs($amount), 0, ',', '.');

        if ($amount < 0) {
            return '-'.$formatted;
        }

        return ($signed && $amount > 0 ? '+' : '').$formatted;
    }
}
