<?php

use App\Http\Controllers\PharmacyController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:farmasi'])->prefix('pharmacy')->name('pharmacy.')->group(function () {
    Route::get('/', [PharmacyController::class, 'index'])->name('index');
    Route::get('/{prescription}', [PharmacyController::class, 'show'])->name('show');
    Route::post('/{prescription}/dispense', [PharmacyController::class, 'dispense'])->name('dispense');
    Route::get('/{prescription}/label', [PharmacyController::class, 'printLabel'])->name('label');
});
