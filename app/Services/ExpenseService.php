<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\House;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ExpenseService
{
    public function __construct(private BalanceService $balances)
    {
    }

    public function create(House $house, User $creator, array $data): Expense
    {
        return DB::transaction(function () use ($house, $creator, $data) {
            $expense = $house->expenses()->create([
                ...$this->expenseAttributes($data),
                'created_by' => $creator->id,
            ]);

            $this->saveShares($expense, $data);

            return $expense;
        });
    }

    public function update(Expense $expense, array $data): Expense
    {
        return DB::transaction(function () use ($expense, $data) {
            $expense->update($this->expenseAttributes($data));
            $expense->shares()->delete();
            $this->saveShares($expense, $data);

            return $expense;
        });
    }

    /**
     * @return array<int, int> [user_id => bagian]
     */
    public function sharesFrom(array $data): array
    {
        $participants = array_map('intval', $data['participants']);

        if ($data['split_type'] === 'equal') {
            return $this->balances->splitEqually((int) $data['amount'], $participants);
        }

        $shares = [];
        foreach ($participants as $userId) {
            $shares[$userId] = (int) ($data['shares'][$userId] ?? 0);
        }

        return $shares;
    }

    private function expenseAttributes(array $data): array
    {
        return collect($data)->only([
            'category_id', 'paid_by', 'title', 'amount', 'expense_date', 'split_type', 'receipt_path', 'note',
        ])->all();
    }

    private function saveShares(Expense $expense, array $data): void
    {
        foreach ($this->sharesFrom($data) as $userId => $amount) {
            if ($amount > 0) {
                $expense->shares()->create(['user_id' => $userId, 'amount' => $amount]);
            }
        }
    }
}
