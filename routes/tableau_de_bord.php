<?php

use App\Http\Controllers\TableauDeBordController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->controller(TableauDeBordController::class)->group(function () {
    Route::get('/tableau-de-bord', 'accueil')->name('tableau-de-bord');
    Route::get('/patient/dashboard', 'patient')->name('patient.dashboard');
    Route::get('/doctor/agenda', 'medecin')->name('doctor.agenda');
});
