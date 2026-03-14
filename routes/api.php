<?php

use App\Http\Controllers\AdmissionEnquiryController;
use App\Http\Controllers\Auth\AdminAuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->prefix('auth')->group(function (): void {
    Route::post('/login', [AdminAuthenticatedSessionController::class, 'store']);

    Route::middleware('auth')->group(function (): void {
        Route::get('/me', [AdminAuthenticatedSessionController::class, 'show']);
        Route::post('/logout', [AdminAuthenticatedSessionController::class, 'destroy']);
    });
});

Route::post('/enquiries', [AdmissionEnquiryController::class, 'store']);
Route::middleware(['web', 'auth'])->get('/enquiries', [AdmissionEnquiryController::class, 'index']);
