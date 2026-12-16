<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

abstract class Controller
{
    use AuthorizesRequests;

    /**
     * Bulan dari query string ?month=YYYY-MM. Nilai kosong atau tidak valid dianggap bulan ini.
     */
    protected function selectedMonth(Request $request): Carbon
    {
        $month = $request->query('month');

        if (is_string($month) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $date = Carbon::createFromFormat('Y-m-d', $month.'-01')->startOfMonth();

            return $date->isAfter(now()) ? now()->startOfMonth() : $date;
        }

        return now()->startOfMonth();
    }
}
