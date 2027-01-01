<?php

use App\Http\Controllers\Doctor\PlanningController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:doctor'])
    ->prefix('doctor')
    ->name('doctor.')
    ->group(function () {
        Route::get('planning', [PlanningController::class, 'index'])->name('planning');
        Route::put('planning', [PlanningController::class, 'update'])->name('planning.update');
        Route::post('unavailabilities', [PlanningController::class, 'store'])->name('unavailabilities.store');
        Route::delete('unavailabilities/{unavailability}', [PlanningController::class, 'destroy'])->name('unavailabilities.destroy');
    });
