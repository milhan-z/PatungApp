<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\House;
use App\Models\User;
use App\Services\ExpenseStats;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(ExpenseStats $stats): View
    {
        $thisMonth = now()->startOfMonth();

        return view('admin.dashboard', [
            'userCount' => User::where('role', 'user')->count(),
            'houseCount' => House::count(),
            'monthTransactions' => Expense::betweenDates($thisMonth, now())->count(),
            'monthly' => $stats->monthlyTotals(Expense::query(), $thisMonth, countOnly: true),
            'topCategories' => $stats->byCategory(Expense::query())->sortByDesc('count')->take(5)->values(),
            'latestHouses' => House::withCount('members')->with('creator')->latest()->limit(5)->get(),
        ]);
    }
}
