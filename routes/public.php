<?php

use App\Http\Controllers\PublicCatalogueController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'public.home')->name('home');
Route::view('/a-propos', 'public.about')->name('about');
Route::get('/medecins', [PublicCatalogueController::class, 'doctors'])->name('doctors');
Route::get('/examens', [PublicCatalogueController::class, 'exams'])->name('exams');
Route::view('/contact', 'public.contact')->name('contact');
Route::view('/demander-un-compte', 'auth.request-account')->name('account-requests.create');
