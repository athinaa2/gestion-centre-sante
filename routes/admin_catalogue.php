<?php

use App\Http\Controllers\Admin\ClosureController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\NurseController;
use App\Http\Controllers\Admin\ExamTypeController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SpecialtyController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('closures', [ClosureController::class, 'index'])->name('closures');
        Route::post('closures', [ClosureController::class, 'store'])->name('closures.store');
        Route::delete('closures/{closure}', [ClosureController::class, 'destroy'])->name('closures.destroy');

        // Lien « Catalogue » du menu admin.
        Route::redirect('catalogue', '/admin/specialties')->name('catalogue');
        Route::resource('specialties', SpecialtyController::class)->except('show');
        Route::resource('services', ServiceController::class)->except('show');
        Route::resource('rooms', RoomController::class)->except('show');
        Route::resource('doctors', DoctorController::class)->except('show');
        Route::resource('nurses', NurseController::class)->except('show');
        Route::resource('exam-types', ExamTypeController::class)->except('show');
    });
