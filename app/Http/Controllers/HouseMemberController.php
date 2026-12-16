<?php

namespace App\Http\Controllers;

use App\Models\House;
use App\Models\User;
use App\Services\BalanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HouseMemberController extends Controller
{
    public function updateRole(Request $request, House $house, User $user): RedirectResponse
    {
        $this->authorize('manageMembers', $house);
        abort_unless($user->isMemberOf($house), 404);

        $role = $request->validate(['role' => ['required', 'in:bendahara,anggota']])['role'];

        if ($role === 'anggota' && $this->treasurerCount($house) === 1 && $user->isTreasurerOf($house)) {
            return back()->with('error', 'Kos harus punya minimal satu bendahara.');
        }

        $house->members()->updateExistingPivot($user->id, ['role' => $role]);
        $house->log($request->user(), "{$request->user()->firstName()} menjadikan {$user->firstName()} {$role}");

        return back()->with('success', "{$user->firstName()} sekarang {$role}.");
    }

    public function destroy(Request $request, House $house, User $user, BalanceService $balances): RedirectResponse
    {
        $actor = $request->user();
        $leaving = $actor->is($user);

        if ($leaving) {
            $this->authorize('view', $house);
        } else {
            $this->authorize('manageMembers', $house);
        }
        abort_unless($user->isMemberOf($house), 404);

        $balance = $balances->balancesFor($house)[$user->id] ?? 0;
        if ($balance !== 0) {
            return back()->with('error', $leaving
                ? 'Saldomu masih '.rupiah($balance).'. Lunasi dulu sebelum keluar.'
                : "{$user->firstName()} masih punya saldo ".rupiah($balance).'. Lunasi dulu sebelum dikeluarkan.');
        }

        $hasPending = $house->settlements()->where('status', 'pending')
            ->where(fn ($q) => $q->where('from_user_id', $user->id)->orWhere('to_user_id', $user->id))
            ->exists();
        if ($hasPending) {
            return back()->with('error', "Masih ada pembayaran {$user->firstName()} yang menunggu konfirmasi. Selesaikan dulu.");
        }

        $memberCount = $house->members()->count();
        if ($memberCount > 1 && $user->isTreasurerOf($house) && $this->treasurerCount($house) === 1) {
            return back()->with('error', 'Jadikan anggota lain bendahara dulu, baru '.($leaving ? 'kamu bisa keluar.' : 'keluarkan.'));
        }

        if ($memberCount === 1) {
            $name = $house->name;
            $house->delete();

            return redirect()->route('houses.index')->with('success', "Kamu keluar dan kos {$name} dihapus karena tidak ada anggota lagi.");
        }

        $house->members()->detach($user->id);
        $house->log($actor, $leaving
            ? "{$user->firstName()} keluar dari kos"
            : "{$actor->firstName()} mengeluarkan {$user->firstName()} dari kos");

        if ($leaving) {
            session()->forget('current_house_id');

            return redirect()->route('houses.index')->with('success', "Kamu sudah keluar dari {$house->name}.");
        }

        return back()->with('success', "{$user->firstName()} sudah dikeluarkan dari kos.");
    }

    private function treasurerCount(House $house): int
    {
        return $house->members()->wherePivot('role', 'bendahara')->count();
    }
}
