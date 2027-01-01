<?php

use Illuminate\Support\Facades\Route;

// Routes de TEST : seulement en local, jamais en production.
if (app()->environment('local')) {
    Route::view('/dev/patient/dashboard', 'patient.dashboard')->name('patient.dashboard');
    Route::view('/dev/admin/statistics', 'admin.statistics')->name('admin.statistics');
    // ... une ligne par page
}