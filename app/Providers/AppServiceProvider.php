<?php

namespace App\Providers;

use App\Models\House;
use App\Models\Settlement;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Paginator::defaultView('pagination.default');

        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            $houses = $user->houses()->orderBy('name')->get();

            $currentHouse = $this->currentHouse($houses);

            $view->with([
                'navHouses' => $houses,
                'currentHouse' => $currentHouse,
                // Jumlah pembayaran yang menunggu jawaban pengguna, untuk badge di navigasi.
                'pendingForMe' => $currentHouse
                    ? Settlement::where('house_id', $currentHouse->id)->where('to_user_id', $user->id)->where('status', 'pending')->count()
                    : 0,
            ]);
        });
    }

    /**
     * Kos yang sedang dibuka: dari parameter route, kalau tidak ada pakai kos terakhir yang dibuka.
     */
    private function currentHouse($houses): ?House
    {
        $route = request()->route();
        $fromRoute = $route?->parameter('house') ?? $route?->parameter('settlement')?->house;

        if ($fromRoute instanceof House && $houses->contains($fromRoute)) {
            session(['current_house_id' => $fromRoute->id]);

            return $houses->firstWhere('id', $fromRoute->id);
        }

        return $houses->firstWhere('id', session('current_house_id')) ?? $houses->first();
    }
}
