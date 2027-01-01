<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'public.home')->name('home');
Route::view('/a-propos', 'public.about')->name('about');
Route::view('/medecins', 'public.doctors')->name('doctors');
Route::view('/contact', 'public.contact')->name('contact');
Route::view('/demander-un-compte', 'auth.request-account')->name('account-requests.create');
