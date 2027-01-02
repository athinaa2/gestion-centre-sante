<?php

use App\Http\Controllers\Admin\AccountReviewController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('demandes', [AccountReviewController::class, 'index'])->name('account-requests');
    Route::post('demandes/{accountRequest}/approuver', [AccountReviewController::class, 'approve'])->name('account-requests.approve');
    Route::post('demandes/{accountRequest}/refuser', [AccountReviewController::class, 'reject'])->name('account-requests.reject');

    Route::get('utilisateurs', [UserController::class, 'index'])->name('users');
    Route::get('utilisateurs/creer', [UserController::class, 'create'])->name('users.create');
    Route::post('utilisateurs', [UserController::class, 'store'])->name('users.store');
    Route::get('utilisateurs/{user}/modifier', [UserController::class, 'edit'])->name('users.edit');
    Route::put('utilisateurs/{user}', [UserController::class, 'update'])->name('users.update');
    Route::post('utilisateurs/{user}/statut', [UserController::class, 'toggle'])->name('users.toggle');
});
