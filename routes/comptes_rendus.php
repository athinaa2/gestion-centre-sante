<?php

use App\Http\Controllers\CompteRenduController;
use App\Http\Controllers\MesCompteRenduController;
use App\Http\Controllers\OrdonnanceController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\PieceJointeController;
use App\Http\Controllers\ResultatController;
use Illuminate\Support\Facades\Route;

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
Route::middleware('auth')->group(function () {
    Route::get('/doctor/comptes-rendus', [\App\Http\Controllers\CompteRenduController::class, 'index'])->name('doctor.report');
    Route::get('/patient/dossier', [\App\Http\Controllers\MesCompteRenduController::class, 'index'])->name('patient.record');
});
Route::middleware('auth')->group(function () {
    Route::get('/patient/dashboard', [\App\Http\Controllers\TableauDeBordController::class, 'patient'])->name('patient.dashboard');
    Route::get('/doctor/agenda', [\App\Http\Controllers\TableauDeBordController::class, 'medecin'])->name('doctor.agenda');
});
Route::middleware('auth')->get('/ordonnances', [OrdonnanceController::class, 'index'])->name('ordonnances.index');