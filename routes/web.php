<?php

use App\Http\Controllers\Admin\FarmController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // Farm Management
    Route::resource('farms', FarmController::class);
    Route::get('farms/{farm}/harvests', [FarmController::class, 'harvests'])->name('farms.harvests');
    Route::get('farms/{farm}/metrics', [FarmController::class, 'metrics'])->name('farms.metrics');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
