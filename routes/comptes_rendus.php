<?php

use App\Http\Controllers\CompteRenduController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Connexion rapide, en local seulement. À SUPPRIMER avant le rendu.
if (app()->environment('local')) {
    Route::get('/dev/f4/{email}', function (string $email) {
        auth()->login(User::where('email', $email)->firstOrFail());
        request()->session()->regenerate();

        return redirect()->route('comptes-rendus.index');
    });
}

Route::middleware('auth')->prefix('comptes-rendus')->name('comptes-rendus.')->controller(CompteRenduController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{appointment}', 'edit')->whereNumber('appointment')->name('edit');
    Route::post('/{appointment}', 'save')->whereNumber('appointment')->name('save');
    Route::post('/{appointment}/corriger', 'corriger')->whereNumber('appointment')->name('corriger');
});
