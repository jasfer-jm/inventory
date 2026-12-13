<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Landing page (dark gradient, Sign in / Sign up)
Route::view('/', 'welcome')->name('home');

// Breeze redirects here after login
Route::redirect('/dashboard', '/items')->middleware('auth')->name('dashboard');

// Logged-in users (rate limited)
Route::middleware(['auth', 'throttle:60,1'])->group(function () {
    Route::resource('items', ItemController::class);
    Route::get('items/{item}/attachment', [ItemController::class, 'attachment'])->name('items.attachment');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin only (RBAC)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
    });

require __DIR__.'/auth.php';
