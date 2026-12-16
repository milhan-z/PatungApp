<?php

namespace App\Services;

use App\Models\Category;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class ExpenseStats
{
    /**
     * Total per kategori, urut dari terbesar.
     *
     * @return Collection<int, array{name: string, color: string, count: int, total: int}>
     */
    public function byCategory(Builder $expenses): Collection
    {
        $totals = (clone $expenses)
            ->reorder()
            ->groupBy('category_id')
            ->selectRaw('category_id, COUNT(*) as count, SUM(amount) as total')
            ->get();

        $categories = Category::whereIn('id', $totals->pluck('category_id'))->get()->keyBy('id');

        return $totals
            ->map(fn ($row) => [
                'name' => $categories[$row->category_id]->name,
                'color' => $categories[$row->category_id]->color,
                'count' => (int) $row->count,
                'total' => (int) $row->total,
            ])
            ->sortByDesc('total')
            ->values();
    }

    /**
     * Total (atau jumlah transaksi) per bulan untuk beberapa bulan terakhir, berakhir di $lastMonth.
     * Dikelompokkan di PHP supaya tidak bergantung fungsi tanggal khusus MySQL.
     *
     * @return array<string, int> [label bulan => nilai]
     */
    public function monthlyTotals(Builder $expenses, CarbonInterface $lastMonth, int $months = 6, bool $countOnly = false): array
    {
        $first = $lastMonth->copy()->startOfMonth()->subMonthsNoOverflow($months - 1);

        $result = [];
        for ($i = 0; $i < $months; $i++) {
            $result[$first->copy()->addMonthsNoOverflow($i)->format('Y-m')] = 0;
        }

        (clone $expenses)
            ->reorder()
            ->betweenDates($first, $lastMonth->copy()->endOfMonth())
            ->get(['expense_date', 'amount'])
            ->each(function ($expense) use (&$result, $countOnly) {
                $result[$expense->expense_date->format('Y-m')] += $countOnly ? 1 : $expense->amount;
            });

        return collect($result)
            ->mapWithKeys(fn ($value, $key) => [Carbon::createFromFormat('Y-m-d', $key.'-01')->translatedFormat('M Y') => $value])
            ->all();
    }
}
