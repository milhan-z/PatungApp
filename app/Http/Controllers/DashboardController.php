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

        // Satu akun hanya ikut satu kos. Yang sudah punya kos langsung ke berandanya.
        $house = $user->houses()->first();

        return $house
            ? redirect()->route('houses.show', $house)
            : redirect()->route('houses.index');
    }
}
