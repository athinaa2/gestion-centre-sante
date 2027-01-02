<?php

use App\Http\Controllers\Admin\AccountReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('demandes', [AccountReviewController::class, 'index'])->name('account-requests');
    Route::post('demandes/{accountRequest}/approuver', [AccountReviewController::class, 'approve'])->name('account-requests.approve');
    Route::post('demandes/{accountRequest}/refuser', [AccountReviewController::class, 'reject'])->name('account-requests.reject');
});
