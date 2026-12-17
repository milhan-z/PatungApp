<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\House;
use Carbon\CarbonInterface;

class MonthlyReport
{
    public function __construct(private BalanceService $balances, private ExpenseStats $stats)
    {
    }

    /**
     * Semua angka untuk pratinjau laporan dan PDF bulanan, supaya keduanya selalu sama.
     */
    public function build(House $house, CarbonInterface $month): array
    {
        $from = $month->copy()->startOfMonth();
        $to = $month->copy()->endOfMonth();

        $query = Expense::where('house_id', $house->id)->betweenDates($from, $to);
        $expenses = (clone $query)->with(['category', 'payer'])->orderBy('expense_date')->orderBy('id')->get();
        $total = (int) $expenses->sum('amount');

        $members = $house->members;
        $memberCount = $members->count();

        $byCategory = $this->stats->byCategory($query)->map(fn ($row) => [
            ...$row,
            'percent' => $total > 0 ? round($row['total'] / $total * 100, 1) : 0,
        ]);

        $period = $this->balances->periodSummary($house, $from, $to);
        // Saldo awal = saldo sampai akhir bulan sebelumnya, supaya tiap baris bisa dijumlah:
        // saldo awal + menalangi - bagian + bayar/terima = saldo akhir.
        $opening = $this->balances->balancesFor($house, $from->copy()->subDay());
        $closing = $this->balances->balancesFor($house, $to);

        $memberRows = $members->map(fn ($member) => [
            'name' => $member->name,
            'opening' => $opening[$member->id] ?? 0,
            'paid' => $period[$member->id]['paid'] ?? 0,
            'share' => $period[$member->id]['share'] ?? 0,
            'settled' => ($period[$member->id]['sent'] ?? 0) - ($period[$member->id]['received'] ?? 0),
            'balance' => $closing[$member->id] ?? 0,
        ]);

        $names = $members->pluck('name', 'id');
        $suggestions = collect($this->balances->suggestions($closing))->map(fn ($s) => [
            'from' => $names[$s['from']] ?? 'Mantan anggota',
            'to' => $names[$s['to']] ?? 'Mantan anggota',
            'amount' => $s['amount'],
        ]);

        return [
            'house' => $house,
            'month' => $from,
            'periodLabel' => '1 sampai '.$to->day.' '.$from->translatedFormat('F Y'),
            'total' => $total,
            'count' => $expenses->count(),
            'memberCount' => $memberCount,
            'average' => $memberCount > 0 ? intdiv($total, $memberCount) : 0,
            'byCategory' => $byCategory,
            'expenses' => $expenses,
            'memberRows' => $memberRows,
            'suggestions' => $suggestions,
        ];
    }
}
