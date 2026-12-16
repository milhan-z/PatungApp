<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\ExpenseShare;
use App\Models\House;
use App\Models\Settlement;
use Carbon\CarbonInterface;

class BalanceService
{
    /**
     * Saldo tiap orang di kos. Positif: orang lain berutang ke dia. Negatif: dia harus bayar.
     *
     * @return array<int, int> [user_id => saldo]
     */
    public function balancesFor(House $house, ?CarbonInterface $until = null): array
    {
        $balances = $house->members()->pluck('users.id')->mapWithKeys(fn ($id) => [$id => 0])->all();

        $paid = Expense::where('house_id', $house->id)
            ->when($until, fn ($q) => $q->whereDate('expense_date', '<=', $until))
            ->groupBy('paid_by')
            ->selectRaw('paid_by as user_id, SUM(amount) as total')
            ->pluck('total', 'user_id');

        $owed = ExpenseShare::join('expenses', 'expenses.id', '=', 'expense_shares.expense_id')
            ->where('expenses.house_id', $house->id)
            ->when($until, fn ($q) => $q->whereDate('expenses.expense_date', '<=', $until))
            ->groupBy('expense_shares.user_id')
            ->selectRaw('expense_shares.user_id as user_id, SUM(expense_shares.amount) as total')
            ->pluck('total', 'user_id');

        $confirmed = Settlement::where('house_id', $house->id)
            ->where('status', 'confirmed')
            ->when($until, fn ($q) => $q->whereDate('paid_at', '<=', $until));

        $sent = (clone $confirmed)->groupBy('from_user_id')
            ->selectRaw('from_user_id as user_id, SUM(amount) as total')
            ->pluck('total', 'user_id');

        $received = (clone $confirmed)->groupBy('to_user_id')
            ->selectRaw('to_user_id as user_id, SUM(amount) as total')
            ->pluck('total', 'user_id');

        foreach ([[$paid, 1], [$owed, -1], [$sent, 1], [$received, -1]] as [$totals, $sign]) {
            foreach ($totals as $userId => $total) {
                $balances[$userId] = ($balances[$userId] ?? 0) + $sign * (int) $total;
            }
        }

        return $balances;
    }

    /**
     * Saran pelunasan dengan jumlah transfer sesedikit mungkin (greedy, maksimal n-1 transfer).
     *
     * @param  array<int, int>  $balances
     * @return array<int, array{from: int, to: int, amount: int}>
     */
    public function suggestions(array $balances): array
    {
        $creditors = [];
        $debtors = [];

        foreach ($balances as $userId => $balance) {
            if ($balance > 0) {
                $creditors[$userId] = $balance;
            } elseif ($balance < 0) {
                $debtors[$userId] = -$balance;
            }
        }

        $result = [];

        while ($creditors && $debtors) {
            $this->sortDescending($creditors);
            $this->sortDescending($debtors);

            $to = array_key_first($creditors);
            $from = array_key_first($debtors);
            $amount = min($creditors[$to], $debtors[$from]);

            $result[] = ['from' => $from, 'to' => $to, 'amount' => $amount];

            $creditors[$to] -= $amount;
            $debtors[$from] -= $amount;

            if ($creditors[$to] === 0) {
                unset($creditors[$to]);
            }
            if ($debtors[$from] === 0) {
                unset($debtors[$from]);
            }
        }

        return $result;
    }

    /**
     * Bagi rata dalam rupiah utuh. Sisa pembagian diberikan Rp1 per orang mulai dari id terkecil,
     * supaya hasilnya selalu sama (deterministik) dan totalnya pas dengan nominal.
     *
     * @param  array<int, int>  $userIds
     * @return array<int, int> [user_id => bagian]
     */
    public function splitEqually(int $amount, array $userIds): array
    {
        $userIds = array_values(array_unique($userIds));
        sort($userIds);

        $count = count($userIds);
        $base = intdiv($amount, $count);
        $remainder = $amount % $count;

        $shares = [];
        foreach ($userIds as $index => $userId) {
            $shares[$userId] = $base + ($index < $remainder ? 1 : 0);
        }

        return $shares;
    }

    /**
     * Pasangan "from-to" yang masih punya pembayaran menunggu konfirmasi.
     *
     * @return array<string, true>
     */
    public function pendingPairs(House $house): array
    {
        return Settlement::where('house_id', $house->id)
            ->where('status', 'pending')
            ->get(['from_user_id', 'to_user_id'])
            ->mapWithKeys(fn ($s) => [$s->from_user_id.'-'.$s->to_user_id => true])
            ->all();
    }

    /**
     * Rekap per anggota dalam satu periode: menalangi, bagian, bayar/terima (confirmed).
     *
     * @return array<int, array{paid: int, share: int, sent: int, received: int}>
     */
    public function periodSummary(House $house, CarbonInterface $from, CarbonInterface $to): array
    {
        $summary = $house->members()->pluck('users.id')
            ->mapWithKeys(fn ($id) => [$id => ['paid' => 0, 'share' => 0, 'sent' => 0, 'received' => 0]])
            ->all();

        $add = function ($totals, string $key) use (&$summary) {
            foreach ($totals as $userId => $total) {
                $summary[$userId] ??= ['paid' => 0, 'share' => 0, 'sent' => 0, 'received' => 0];
                $summary[$userId][$key] += (int) $total;
            }
        };

        $add(Expense::where('house_id', $house->id)
            ->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()])
            ->groupBy('paid_by')
            ->selectRaw('paid_by as user_id, SUM(amount) as total')
            ->pluck('total', 'user_id'), 'paid');

        $add(ExpenseShare::join('expenses', 'expenses.id', '=', 'expense_shares.expense_id')
            ->where('expenses.house_id', $house->id)
            ->whereBetween('expenses.expense_date', [$from->toDateString(), $to->toDateString()])
            ->groupBy('expense_shares.user_id')
            ->selectRaw('expense_shares.user_id as user_id, SUM(expense_shares.amount) as total')
            ->pluck('total', 'user_id'), 'share');

        $confirmed = Settlement::where('house_id', $house->id)
            ->where('status', 'confirmed')
            ->whereBetween('paid_at', [$from->toDateString(), $to->toDateString()]);

        $add((clone $confirmed)->groupBy('from_user_id')
            ->selectRaw('from_user_id as user_id, SUM(amount) as total')
            ->pluck('total', 'user_id'), 'sent');

        $add((clone $confirmed)->groupBy('to_user_id')
            ->selectRaw('to_user_id as user_id, SUM(amount) as total')
            ->pluck('total', 'user_id'), 'received');

        return $summary;
    }

    /**
     * Urutkan menurun berdasarkan nominal; jika sama, id terkecil dulu supaya hasil stabil.
     */
    private function sortDescending(array &$amounts): void
    {
        uksort($amounts, fn ($a, $b) => [$amounts[$b], $a] <=> [$amounts[$a], $b]);
    }
}
