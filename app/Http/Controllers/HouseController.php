<?php

namespace App\Http\Controllers;

use App\Http\Requests\JoinHouseRequest;
use App\Http\Requests\StoreHouseRequest;
use App\Models\Expense;
use App\Models\House;
use App\Models\Settlement;
use App\Services\BalanceService;
use App\Services\ExpenseStats;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HouseController extends Controller
{
    public function __construct(private BalanceService $balances)
    {
    }

    /**
     * Halaman awal untuk pengguna yang belum punya kos: buat kos baru atau gabung pakai kode.
     * Pengguna yang sudah punya kos langsung dibawa ke beranda kosnya.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if ($house = $request->user()->houses()->first()) {
            return redirect()->route('houses.show', $house);
        }

        return view('houses.index');
    }

    public function store(StoreHouseRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($redirect = $this->alreadyInHouse($request)) {
            return $redirect;
        }

        $house = DB::transaction(function () use ($request, $user) {
            $house = House::create([
                ...$request->validated(),
                'invite_code' => House::generateInviteCode(),
                'created_by' => $user->id,
            ]);

            $house->members()->attach($user->id, ['role' => 'bendahara', 'joined_at' => now()]);
            $house->log($user, "{$user->firstName()} membuat kos {$house->name}");

            return $house;
        });

        return redirect()->route('houses.edit', $house)
            ->with('success', "Kos {$house->name} sudah dibuat. Bagikan kode {$house->invite_code} ke teman kosmu.");
    }

    public function join(JoinHouseRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($redirect = $this->alreadyInHouse($request)) {
            return $redirect;
        }
        $house = $request->house();

        $house->members()->attach($user->id, ['role' => 'anggota', 'joined_at' => now()]);
        $house->log($user, "{$user->firstName()} bergabung ke kos");

        return redirect()->route('houses.show', $house)->with('success', "Kamu sudah bergabung ke {$house->name}.");
    }

    public function show(Request $request, House $house, ExpenseStats $stats): View
    {
        $this->authorize('view', $house);

        $user = $request->user();
        $month = $this->selectedMonth($request);
        $members = $house->members;

        $balances = $this->balances->balancesFor($house);
        $suggestions = collect($this->balances->suggestions($balances));
        $pendingPairs = $this->balances->pendingPairs($house);

        $monthExpenses = Expense::where('house_id', $house->id)
            ->betweenDates($month, $month->copy()->endOfMonth());

        return view('houses.show', [
            'house' => $house,
            'month' => $month,
            'members' => $members->keyBy('id'),
            'myBalance' => $balances[$user->id] ?? 0,
            'myDebts' => $suggestions->where('from', $user->id)->values(),
            'myCredits' => $suggestions->where('to', $user->id)->values(),
            'pendingPairs' => $pendingPairs,
            'byCategory' => $stats->byCategory($monthExpenses),
            'monthly' => $stats->monthlyTotals(Expense::where('house_id', $house->id), $month),
            'monthTotal' => (int) (clone $monthExpenses)->sum('amount'),
            'monthCount' => (clone $monthExpenses)->count(),
            'pendingCount' => $house->settlements()->where('status', 'pending')->count(),
            'incoming' => Settlement::with('fromUser')
                ->where('house_id', $house->id)
                ->where('to_user_id', $user->id)
                ->where('status', 'pending')
                ->latest()
                ->get(),
            'activities' => $house->activityLogs()->with('user')->latest('created_at')->latest('id')->limit(5)->get(),
        ]);
    }

    public function edit(Request $request, House $house): View
    {
        $this->authorize('view', $house);

        return view('houses.edit', [
            'house' => $house,
            'members' => $house->members,
            'balances' => $this->balances->balancesFor($house),
            'isTreasurer' => $request->user()->isTreasurerOf($house),
        ]);
    }

    public function update(StoreHouseRequest $request, House $house): RedirectResponse
    {
        $this->authorize('update', $house);

        $house->update($request->validated());
        $house->log($request->user(), "{$request->user()->firstName()} mengubah info kos");

        return redirect()->route('houses.edit', $house)->with('success', 'Info kos sudah disimpan.');
    }

    /**
     * Hapus kos beserta semua datanya. Hanya bendahara, dan hanya kalau semua saldo sudah nol
     * dan tidak ada pembayaran yang menunggu konfirmasi, supaya tidak ada utang yang hilang.
     */
    public function destroy(Request $request, House $house): RedirectResponse
    {
        $this->authorize('delete', $house);

        $unsettled = collect($this->balances->balancesFor($house))->filter()->count();
        if ($unsettled > 0) {
            return back()->with('error', "Masih ada {$unsettled} anggota yang saldonya belum nol. Lunasi dulu sebelum menghapus kos.");
        }

        if ($house->settlements()->where('status', 'pending')->exists()) {
            return back()->with('error', 'Masih ada pembayaran yang menunggu konfirmasi. Selesaikan dulu sebelum menghapus kos.');
        }

        $files = $house->expenses()->whereNotNull('receipt_path')->pluck('receipt_path')
            ->merge($house->settlements()->whereNotNull('proof_path')->pluck('proof_path'))
            ->all();

        $name = $house->name;
        $house->delete();
        Storage::disk('public')->delete($files);
        session()->forget('current_house_id');

        return redirect()->route('houses.index')->with('success', "{$name} beserta semua datanya sudah dihapus.");
    }

    /**
     * Satu akun hanya untuk satu kos. Kalau mau pindah, keluar dulu lewat Pengaturan kos.
     */
    private function alreadyInHouse(Request $request): ?RedirectResponse
    {
        $house = $request->user()->houses()->first();

        if (! $house) {
            return null;
        }

        return redirect()->route('houses.show', $house)
            ->with('error', "Kamu sudah tergabung di {$house->name}. Satu akun hanya untuk satu kos, jadi keluar dulu lewat Pengaturan kos kalau mau pindah.");
    }
}
