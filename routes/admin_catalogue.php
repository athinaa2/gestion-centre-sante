<?php

use App\Http\Controllers\Admin\ExamTypeController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SpecialtyController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('specialties', SpecialtyController::class)->except('show');
        Route::resource('services', ServiceController::class)->except('show');
        Route::resource('rooms', RoomController::class)->except('show');
        Route::resource('exam-types', ExamTypeController::class)->except('show');
    });
