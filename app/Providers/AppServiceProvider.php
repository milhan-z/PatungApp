<?php

namespace App\Providers;

use App\Models\House;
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

            $view->with([
                'navHouses' => $houses,
                'currentHouse' => $this->currentHouse($houses),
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
