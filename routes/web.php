<?php

use App\Http\Controllers\Admin\DeleafingBatchController;
use App\Http\Controllers\Admin\DryingBatchController;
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
    
    // Processing - Drying
    Route::resource('drying-batches', DryingBatchController::class);
    Route::post('drying-batches/{dryingBatch}/start-drying', [DryingBatchController::class, 'startDrying'])
        ->name('drying-batches.start-drying');
    Route::post('drying-batches/{dryingBatch}/complete-drying', [DryingBatchController::class, 'completeDrying'])
        ->name('drying-batches.complete-drying');
    Route::post('drying-batches/{dryingBatch}/add-bags', [DryingBatchController::class, 'addBags'])
        ->name('drying-batches.add-bags');
    Route::post('drying-batches/{dryingBatch}/complete-bagging', [DryingBatchController::class, 'completeBagging'])
        ->name('drying-batches.complete-bagging');
    
    // Processing - Deleafing
    Route::resource('deleafing-batches', DeleafingBatchController::class);
    Route::post('deleafing-batches/{deleafingBatch}/start-preparation', [DeleafingBatchController::class, 'startPreparation'])
        ->name('deleafing-batches.start-preparation');
    Route::post('deleafing-batches/{deleafingBatch}/start-feeding', [DeleafingBatchController::class, 'startFeeding'])
        ->name('deleafing-batches.start-feeding');
    Route::post('deleafing-batches/{deleafingBatch}/start-deleafing', [DeleafingBatchController::class, 'startDeleafing'])
        ->name('deleafing-batches.start-deleafing');
    Route::post('deleafing-batches/{deleafingBatch}/complete-deleafing', [DeleafingBatchController::class, 'completeDeleafing'])
        ->name('deleafing-batches.complete-deleafing');
    Route::post('deleafing-batches/{deleafingBatch}/create-bales', [DeleafingBatchController::class, 'createBales'])
        ->name('deleafing-batches.create-bales');
    Route::post('deleafing-batches/{deleafingBatch}/complete-baling', [DeleafingBatchController::class, 'completeBaling'])
        ->name('deleafing-batches.complete-baling');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
