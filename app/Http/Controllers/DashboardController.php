<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $houses = $user->houses()->get();

        if ($houses->count() === 1) {
            return redirect()->route('houses.show', $houses->first());
        }

        return redirect()->route('houses.index');
    }
}
