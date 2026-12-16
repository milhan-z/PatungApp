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

if (! function_exists('terbilang')) {
    /**
     * Angka ke kata dalam bahasa Indonesia, untuk baris "uang sejumlah" di kuitansi.
     * Contoh: 204000 menjadi "dua ratus empat ribu".
     */
    function terbilang(int $number): string
    {
        $words = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];

        if ($number < 12) {
            return $words[$number];
        }
        if ($number < 20) {
            return $words[$number - 10].' belas';
        }
        if ($number < 100) {
            return trim($words[intdiv($number, 10)].' puluh '.$words[$number % 10]);
        }
        if ($number < 200) {
            return trim('seratus '.terbilang($number - 100));
        }
        if ($number < 1000) {
            return trim($words[intdiv($number, 100)].' ratus '.terbilang($number % 100));
        }
        if ($number < 2000) {
            return trim('seribu '.terbilang($number - 1000));
        }
        if ($number < 1000000) {
            return trim(terbilang(intdiv($number, 1000)).' ribu '.terbilang($number % 1000));
        }
        if ($number < 1000000000) {
            return trim(terbilang(intdiv($number, 1000000)).' juta '.terbilang($number % 1000000));
        }

        return trim(terbilang(intdiv($number, 1000000000)).' miliar '.terbilang($number % 1000000000));
    }
}
