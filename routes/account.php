<?php

use Illuminate\Support\Facades\Route;

// Page d'arrivée après connexion (config/fortify.php : 'home' => '/home').
Route::get('/home', [\App\Http\Controllers\TableauDeBordController::class, 'accueil'])->middleware('auth')->name('home');

Route::view('/password/change', 'auth.change-password')->middleware('auth')->name('password.change');

Route::view('/security/two-factor', 'auth.two-factor')
    ->middleware(['auth', 'password.confirm'])->name('security.two-factor');
