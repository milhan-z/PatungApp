<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\HouseMemberController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettlementController;
use Illuminate\Support\Facades\Route;

// Pengguna yang sudah login langsung dibawa ke berandanya (middleware guest).
Route::view('/', 'landing')->middleware('guest')->name('landing');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Fitur kos hanya untuk penghuni. Admin cukup melihat daftar kos dan mengunduh laporannya.
    Route::middleware('not-admin')->group(function () {
        Route::get('/houses', [HouseController::class, 'index'])->name('houses.index');
        Route::post('/houses', [HouseController::class, 'store'])->name('houses.store');
        Route::post('/houses/join', [HouseController::class, 'join'])->middleware('throttle:10,1')->name('houses.join');
        Route::get('/houses/{house}', [HouseController::class, 'show'])->name('houses.show');
        Route::get('/houses/{house}/settings', [HouseController::class, 'edit'])->name('houses.edit');
        Route::put('/houses/{house}/settings', [HouseController::class, 'update'])->name('houses.update');
        Route::delete('/houses/{house}', [HouseController::class, 'destroy'])->name('houses.destroy');

        Route::patch('/houses/{house}/members/{user}/role', [HouseMemberController::class, 'updateRole'])->name('houses.members.role');
        Route::delete('/houses/{house}/members/{user}', [HouseMemberController::class, 'destroy'])->name('houses.members.destroy');

        Route::post('/houses/{house}/expenses/copy-last-month', [ExpenseController::class, 'copyLastMonth'])->name('houses.expenses.copy');
        Route::resource('houses.expenses', ExpenseController::class)->scoped();

        Route::get('/houses/{house}/balances', [BalanceController::class, 'index'])->name('houses.balances');

        Route::get('/houses/{house}/settlements', [SettlementController::class, 'index'])->name('houses.settlements.index');
        Route::get('/houses/{house}/settlements/create', [SettlementController::class, 'create'])->name('houses.settlements.create');
        Route::post('/houses/{house}/settlements', [SettlementController::class, 'store'])->name('houses.settlements.store');
        Route::patch('/settlements/{settlement}/confirm', [SettlementController::class, 'confirm'])->name('settlements.confirm');
        Route::patch('/settlements/{settlement}/reject', [SettlementController::class, 'reject'])->name('settlements.reject');
        Route::delete('/settlements/{settlement}', [SettlementController::class, 'destroy'])->name('settlements.destroy');

        Route::get('/houses/{house}/reports', [ReportController::class, 'index'])->name('houses.reports');
    });

    Route::get('/houses/{house}/reports/pdf', [ReportController::class, 'monthly'])->name('houses.reports.pdf');
    Route::get('/settlements/{settlement}/receipt', [ReportController::class, 'receipt'])->name('settlements.receipt');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::resource('categories', Admin\CategoryController::class)->except('show');
        Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/toggle', [Admin\UserController::class, 'toggle'])->name('users.toggle');
        Route::get('/houses', [Admin\HouseController::class, 'index'])->name('houses.index');
    });
});

require __DIR__.'/auth.php';
