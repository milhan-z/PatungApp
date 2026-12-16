<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\House;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HouseController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $month = now()->startOfMonth();

        $houses = House::with('creator')
            ->withCount('members')
            ->withSum(['expenses as month_total' => fn ($q) => $q->betweenDates($month, now())], 'amount')
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.houses.index', compact('houses', 'search', 'month'));
    }
}
