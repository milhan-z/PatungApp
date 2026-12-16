<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Models\Category;
use App\Models\Expense;
use App\Models\House;
use App\Services\ExpenseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function __construct(private ExpenseService $expenses)
    {
    }

    public function index(Request $request, House $house): View
    {
        $this->authorize('view', $house);

        $month = $this->selectedMonth($request);
        $filters = $request->only(['q', 'category', 'paid_by']);
        $userId = $request->user()->id;

        $expenses = $house->expenses()
            ->with(['category', 'payer'])
            ->withSum(['shares as my_share' => fn ($q) => $q->where('user_id', $userId)], 'amount')
            ->betweenDates($month, $month->copy()->endOfMonth())
            ->when($filters['q'] ?? null, fn ($q, $search) => $q->where('title', 'like', '%'.$search.'%'))
            ->when($filters['category'] ?? null, fn ($q, $category) => $q->where('category_id', $category))
            ->when($filters['paid_by'] ?? null, fn ($q, $payer) => $q->where('paid_by', $payer))
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('expenses.index', [
            'house' => $house,
            'month' => $month,
            'expenses' => $expenses,
            'filters' => $filters,
            'hasFilters' => collect($filters)->filter()->isNotEmpty(),
            'categories' => Category::orderBy('name')->get(),
            'members' => $house->members,
        ]);
    }

    public function create(Request $request, House $house): View
    {
        $this->authorize('create', [Expense::class, $house]);

        return view('expenses.form', [
            'house' => $house,
            'expense' => new Expense([
                'paid_by' => $request->user()->id,
                'expense_date' => now(),
                'split_type' => 'equal',
            ]),
            'participants' => $house->members->pluck('id')->all(),
            'shares' => [],
            'categories' => Category::orderBy('name')->get(),
            'members' => $house->members,
        ]);
    }

    public function store(StoreExpenseRequest $request, House $house): RedirectResponse
    {
        $this->authorize('create', [Expense::class, $house]);

        $data = $request->validated();
        $data['receipt_path'] = $request->file('receipt')?->store('receipts', 'public');

        $expense = $this->expenses->create($house, $request->user(), $data);
        $house->log($request->user(), "{$request->user()->firstName()} menambahkan {$expense->title} ".rupiah($expense->amount));

        return redirect()->route('houses.expenses.index', $house)
            ->with('success', "{$expense->title} ".rupiah($expense->amount).' sudah dicatat.');
    }

    public function show(House $house, Expense $expense): View
    {
        $this->authorize('view', $expense);

        $expense->load(['category', 'payer', 'creator', 'shares.user']);

        return view('expenses.show', compact('house', 'expense'));
    }

    public function edit(House $house, Expense $expense): View
    {
        $this->authorize('update', $expense);

        $expense->load('shares');

        return view('expenses.form', [
            'house' => $house,
            'expense' => $expense,
            'participants' => $expense->shares->pluck('user_id')->all(),
            'shares' => $expense->shares->pluck('amount', 'user_id')->all(),
            'categories' => Category::orderBy('name')->get(),
            'members' => $house->members,
        ]);
    }

    public function update(StoreExpenseRequest $request, House $house, Expense $expense): RedirectResponse
    {
        $this->authorize('update', $expense);

        $data = $request->validated();
        if ($request->hasFile('receipt')) {
            $oldReceipt = $expense->receipt_path;
            $data['receipt_path'] = $request->file('receipt')->store('receipts', 'public');
        }

        $this->expenses->update($expense, $data);
        if (isset($oldReceipt)) {
            Storage::disk('public')->delete($oldReceipt);
        }
        $house->log($request->user(), "{$request->user()->firstName()} mengubah {$expense->title} ".rupiah($expense->amount));

        return redirect()->route('houses.expenses.show', [$house, $expense])->with('success', 'Perubahan pengeluaran sudah disimpan.');
    }

    public function destroy(Request $request, House $house, Expense $expense): RedirectResponse
    {
        $this->authorize('delete', $expense);

        $expense->delete();
        if ($expense->receipt_path) {
            Storage::disk('public')->delete($expense->receipt_path);
        }
        $house->log($request->user(), "{$request->user()->firstName()} menghapus {$expense->title} ".rupiah($expense->amount));

        return redirect()->route('houses.expenses.index', $house)->with('success', "{$expense->title} sudah dihapus. Saldo dihitung ulang.");
    }

    /**
     * Salin tagihan rutin (Wifi dan Kebersihan) dari bulan lalu ke bulan ini, dengan pembagian yang sama.
     */
    public function copyLastMonth(Request $request, House $house): RedirectResponse
    {
        $this->authorize('create', [Expense::class, $house]);

        $user = $request->user();
        $thisMonth = now()->startOfMonth();
        $lastMonth = $thisMonth->copy()->subMonthNoOverflow();
        $routineIds = Category::whereIn('name', ['Wifi', 'Kebersihan'])->pluck('id');

        $sources = $house->expenses()->with('shares')
            ->whereIn('category_id', $routineIds)
            ->betweenDates($lastMonth, $lastMonth->copy()->endOfMonth())
            ->get();

        $alreadyThisMonth = $house->expenses()
            ->whereIn('category_id', $routineIds)
            ->betweenDates($thisMonth, now())
            ->pluck('category_id')
            ->all();

        $memberIds = $house->members()->pluck('users.id');

        $copied = DB::transaction(function () use ($sources, $alreadyThisMonth, $memberIds, $house, $user, $thisMonth, $lastMonth) {
            $copied = collect();

            foreach ($sources as $source) {
                $participants = $source->shares->pluck('user_id')->intersect($memberIds);
                if (in_array($source->category_id, $alreadyThisMonth) || ! $memberIds->contains($source->paid_by) || $participants->isEmpty()) {
                    continue;
                }
                // Kalau ada peserta yang sudah keluar, bagian lama tidak lagi pas dengan totalnya, jadi dibagi rata ulang.
                $someoneLeft = $participants->count() < $source->shares->count();

                $date = $thisMonth->copy()->day(min($source->expense_date->day, $thisMonth->daysInMonth));
                $expense = $this->expenses->create($house, $user, [
                    'title' => str_ireplace($lastMonth->translatedFormat('F'), $thisMonth->translatedFormat('F'), $source->title),
                    'amount' => $source->amount,
                    'category_id' => $source->category_id,
                    'paid_by' => $source->paid_by,
                    'expense_date' => $date->isAfter(now()) ? now()->toDateString() : $date->toDateString(),
                    'split_type' => $someoneLeft ? 'equal' : $source->split_type,
                    'participants' => $participants->values()->all(),
                    'shares' => $source->shares->pluck('amount', 'user_id')->all(),
                ]);
                $house->log($user, "{$user->firstName()} menyalin {$expense->title} ".rupiah($expense->amount).' dari bulan lalu');
                $copied->push($expense->title);
            }

            return $copied;
        });

        if ($copied->isEmpty()) {
            return back()->with('error', $sources->isEmpty()
                ? 'Tidak ada pengeluaran Wifi atau Kebersihan bulan lalu untuk disalin.'
                : 'Wifi dan Kebersihan bulan ini sudah dicatat, jadi tidak ada yang disalin.');
        }

        return redirect()->route('houses.expenses.index', $house)
            ->with('success', 'Disalin dari bulan lalu: '.$copied->implode(', ').'.');
    }
}
