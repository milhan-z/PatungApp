<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSettlementRequest;
use App\Models\House;
use App\Models\Settlement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettlementController extends Controller
{
    public function index(Request $request, House $house): View
    {
        $this->authorize('view', $house);

        $userId = $request->user()->id;
        $tab = in_array($request->query('tab'), ['masuk', 'keluar'], true) ? $request->query('tab') : 'semua';

        $settlements = $house->settlements()
            ->with(['fromUser', 'toUser'])
            ->when($tab === 'masuk', fn ($q) => $q->where('to_user_id', $userId))
            ->when($tab === 'keluar', fn ($q) => $q->where('from_user_id', $userId))
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('settlements.index', compact('house', 'settlements', 'tab'));
    }

    public function create(Request $request, House $house): View
    {
        $this->authorize('create', [Settlement::class, $house]);

        $recipients = $house->members->reject(fn ($member) => $member->is($request->user()))->values();

        return view('settlements.create', [
            'house' => $house,
            'recipients' => $recipients,
            'to' => $request->integer('to') ?: null,
            'amount' => $request->integer('amount') ?: null,
        ]);
    }

    public function store(StoreSettlementRequest $request, House $house): RedirectResponse
    {
        $this->authorize('create', [Settlement::class, $house]);

        $user = $request->user();
        $settlement = $house->settlements()->create([
            ...$request->safe()->only(['to_user_id', 'amount', 'paid_at', 'note']),
            'from_user_id' => $user->id,
            'proof_path' => $request->file('proof')?->store('proofs', 'public'),
            'status' => 'pending',
        ]);

        $recipient = $settlement->toUser;
        $house->log($user, "{$user->firstName()} mencatat pembayaran ".rupiah($settlement->amount)." ke {$recipient->firstName()}");

        return redirect()->route('houses.settlements.index', [$house, 'tab' => 'keluar'])
            ->with('success', 'Pembayaran '.rupiah($settlement->amount)." ke {$recipient->firstName()} menunggu konfirmasi.");
    }

    public function confirm(Request $request, Settlement $settlement): RedirectResponse
    {
        return $this->respond($request, $settlement, 'confirmed');
    }

    public function reject(Request $request, Settlement $settlement): RedirectResponse
    {
        return $this->respond($request, $settlement, 'rejected');
    }

    public function destroy(Request $request, Settlement $settlement): RedirectResponse
    {
        $this->authorize('delete', $settlement);

        $settlement->delete();
        if ($settlement->proof_path) {
            Storage::disk('public')->delete($settlement->proof_path);
        }

        $user = $request->user();
        $settlement->house->log($user, "{$user->firstName()} membatalkan pembayaran ".rupiah($settlement->amount)." ke {$settlement->toUser->firstName()}");

        return back()->with('success', 'Pembayaran '.rupiah($settlement->amount).' dibatalkan.');
    }

    private function respond(Request $request, Settlement $settlement, string $status): RedirectResponse
    {
        $this->authorize('respond', $settlement);

        $settlement->update(['status' => $status, 'responded_at' => now()]);

        $user = $request->user();
        $sender = $settlement->fromUser->firstName();
        $amount = rupiah($settlement->amount);
        $verb = $status === 'confirmed' ? 'menerima' : 'menolak';
        $settlement->house->log($user, "{$user->firstName()} {$verb} pembayaran {$amount} dari {$sender}");

        return back()->with('success', $status === 'confirmed'
            ? "Pembayaran {$amount} dari {$sender} diterima. Saldo sudah diperbarui."
            : "Pembayaran {$amount} dari {$sender} ditolak. {$sender} bisa mengirim ulang.");
    }
}
