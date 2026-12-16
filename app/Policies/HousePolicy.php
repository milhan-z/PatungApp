<?php

namespace App\Policies;

use App\Models\House;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class HousePolicy
{
    public function view(User $user, House $house): Response
    {
        return $user->isMemberOf($house)
            ? Response::allow()
            : Response::deny('Kamu bukan anggota kos ini.');
    }

    public function update(User $user, House $house): Response
    {
        return $user->isTreasurerOf($house)
            ? Response::allow()
            : Response::deny('Hanya bendahara yang bisa mengubah pengaturan kos.');
    }

    public function delete(User $user, House $house): Response
    {
        return $user->isTreasurerOf($house)
            ? Response::allow()
            : Response::deny('Hanya bendahara yang bisa menghapus kos.');
    }

    public function manageMembers(User $user, House $house): Response
    {
        return $this->update($user, $house);
    }

    public function downloadReport(User $user, House $house): Response
    {
        return $user->isAdmin() || $user->isMemberOf($house)
            ? Response::allow()
            : Response::deny('Kamu bukan anggota kos ini.');
    }
}
