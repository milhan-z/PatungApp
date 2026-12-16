<?php

namespace App\Http\Controllers;

use App\Models\House;

class HouseController extends Controller
{
    public function show(House $house)
    {
        $this->authorize('view', $house);

        return view('houses.show', compact('house'));
    }
}
