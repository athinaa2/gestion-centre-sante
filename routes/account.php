<?php

use Illuminate\Support\Facades\Route;

// Page d'arrivée après connexion (config/fortify.php : 'home' => '/home').
Route::view('/home', 'home')->middleware('auth')->name('home');

Route::view('/password/change', 'auth.change-password')->middleware('auth')->name('password.change');
