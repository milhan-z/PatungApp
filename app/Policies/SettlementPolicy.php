<?php

namespace App\Policies;

use App\Models\House;
use App\Models\Settlement;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SettlementPolicy
{
    public function create(User $user, House $house): Response
    {
        return $user->isMemberOf($house)
            ? Response::allow()
            : Response::deny('Kamu bukan anggota kos ini.');
    }

    public function respond(User $user, Settlement $settlement): Response
    {
        if ($settlement->to_user_id !== $user->id) {
            return Response::deny('Hanya penerima yang bisa menerima atau menolak pembayaran ini.');
        }

        return $settlement->isPending()
            ? Response::allow()
            : Response::deny('Pembayaran ini sudah dijawab sebelumnya.');
    }

    public function delete(User $user, Settlement $settlement): Response
    {
        if ($settlement->from_user_id !== $user->id) {
            return Response::deny('Hanya pengirim yang bisa membatalkan pembayaran ini.');
        }

        return $settlement->isPending()
            ? Response::allow()
            : Response::deny('Pembayaran yang sudah dijawab tidak bisa dibatalkan.');
    }

    public function receipt(User $user, Settlement $settlement): Response
    {
        if (! $user->isAdmin() && ! $user->isMemberOf($settlement->house)) {
            return Response::deny('Kamu bukan anggota kos ini.');
        }

        return $settlement->status === 'confirmed'
            ? Response::allow()
            : Response::deny('Kuitansi hanya tersedia untuk pembayaran yang sudah diterima.');
    }
}
