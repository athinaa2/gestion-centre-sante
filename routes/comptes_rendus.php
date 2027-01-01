<?php

use App\Http\Controllers\CompteRenduController;
use App\Http\Controllers\MesCompteRenduController;
use App\Http\Controllers\OrdonnanceController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\PieceJointeController;
use App\Http\Controllers\ResultatController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Connexion rapide, en local seulement. À SUPPRIMER avant le rendu.
if (app()->environment('local')) {
    Route::get('/dev/f4/{email}', function (string $email) {
        auth()->login(User::where('email', $email)->firstOrFail());
        request()->session()->regenerate();

        return redirect()->route(auth()->user()->role === 'patient' ? 'mes-comptes-rendus.index' : 'comptes-rendus.index');
    });
}

Route::middleware('auth')->prefix('comptes-rendus')->name('comptes-rendus.')->controller(CompteRenduController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{appointment}', 'edit')->whereNumber('appointment')->name('edit');
    Route::post('/{appointment}', 'save')->whereNumber('appointment')->name('save');
    Route::post('/{appointment}/corriger', 'corriger')->whereNumber('appointment')->name('corriger');
});

Route::middleware('auth')->prefix('mes-comptes-rendus')->name('mes-comptes-rendus.')->controller(MesCompteRenduController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{appointment}', 'show')->whereNumber('appointment')->name('show');
});

Route::middleware('auth')->controller(OrdonnanceController::class)->group(function () {
    Route::get('/ordonnances/{appointment}', 'create')->whereNumber('appointment')->name('ordonnances.create');
    Route::post('/ordonnances/{appointment}', 'store')->whereNumber('appointment')->name('ordonnances.store');
    Route::get('/mes-ordonnances', 'mine')->name('mes-ordonnances');
});

Route::middleware('auth')->prefix('pdf')->name('pdf.')->controller(PdfController::class)->group(function () {
    Route::get('/compte-rendu/{appointment}', 'compteRendu')->whereNumber('appointment')->name('compte-rendu');
    Route::get('/ordonnance/{prescription}', 'ordonnance')->whereNumber('prescription')->name('ordonnance');
});

Route::middleware('auth')->prefix('pieces-jointes')->name('pieces-jointes.')->controller(PieceJointeController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/{appointment}', 'store')->whereNumber('appointment')->name('store');
    Route::get('/{document}/telecharger', 'download')->whereNumber('document')->name('download');
});

Route::middleware('auth')->prefix('resultats')->name('resultats.')->controller(ResultatController::class)->group(function () {
    Route::post('/{appointment}', 'store')->whereNumber('appointment')->name('store');
    Route::get('/{document}/telecharger', 'download')->whereNumber('document')->name('download');
});
