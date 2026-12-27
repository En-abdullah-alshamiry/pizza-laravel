<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Models\Pizza;
use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'ar'], true)) {
        session(['locale' => $locale]);
        return back()->cookie('locale', $locale, 60 * 24 * 365);
    }

    return back();
})->name('lang.switch');

Route::get('/', function () {
    $pizzas = Pizza::orderBy('id')->get();
    return view('welcome', compact('pizzas'));
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard.customer');
    Route::get('/dashboard/orders.json', [CustomerDashboardController::class, 'ordersJson'])->name('dashboard.customer.json');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/orders.json', [AdminDashboardController::class, 'ordersJson'])->name('orders.json');
        Route::patch('/orders/{order}/approve', [AdminDashboardController::class, 'approve'])->name('orders.approve');
    });

require __DIR__ . '/auth.php';
