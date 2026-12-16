<?php

namespace App\Http\Controllers;

use App\Models\House;
use App\Services\BalanceService;
use Illuminate\View\View;

class BalanceController extends Controller
{
    public function index(House $house, BalanceService $service): View
    {
        $this->authorize('view', $house);

        $balances = $service->balancesFor($house);

        return view('balances.index', [
            'house' => $house,
            'members' => $house->members->keyBy('id'),
            'balances' => collect($balances)->sortDesc(),
            'maxAbs' => max(1, ...array_map('abs', $balances ?: [0])),
            'suggestions' => $service->suggestions($balances),
            'pendingPairs' => $service->pendingPairs($house),
        ]);
    }
}
