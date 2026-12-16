<?php

namespace App\Policies;

use App\Models\Expense;
use App\Models\House;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ExpensePolicy
{
    public function create(User $user, House $house): Response
    {
        return $user->isMemberOf($house)
            ? Response::allow()
            : Response::deny('Kamu bukan anggota kos ini.');
    }

    public function view(User $user, Expense $expense): Response
    {
        return $user->isMemberOf($expense->house)
            ? Response::allow()
            : Response::deny('Kamu bukan anggota kos ini.');
    }

    public function update(User $user, Expense $expense): Response
    {
        if (! $user->isMemberOf($expense->house)) {
            return Response::deny('Kamu bukan anggota kos ini.');
        }

        if (! $user->isTreasurerOf($expense->house) && $expense->created_by !== $user->id) {
            return Response::deny('Hanya bendahara atau pencatatnya yang bisa mengubah pengeluaran ini.');
        }

        return $expense->involvesFormerMember()
            ? Response::deny('Pengeluaran ini melibatkan anggota yang sudah keluar, jadi tidak bisa diubah atau dihapus.')
            : Response::allow();
    }

    public function delete(User $user, Expense $expense): Response
    {
        return $this->update($user, $expense);
    }
}
