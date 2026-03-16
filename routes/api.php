<?php

use App\Http\Controllers\AdmissionEnquiryController;
use App\Http\Controllers\Auth\AdminAuthenticatedSessionController;
use App\Http\Controllers\NoticeController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->prefix('auth')->group(function (): void {
    Route::get('/csrf-token', [AdminAuthenticatedSessionController::class, 'csrfToken']);
    Route::post('/login', [AdminAuthenticatedSessionController::class, 'store']);

    Route::middleware('auth')->group(function (): void {
        Route::get('/me', [AdminAuthenticatedSessionController::class, 'show']);
        Route::post('/logout', [AdminAuthenticatedSessionController::class, 'destroy']);
    });
});

Route::post('/enquiries', [AdmissionEnquiryController::class, 'store']);
Route::middleware(['web', 'auth'])->get('/enquiries', [AdmissionEnquiryController::class, 'index']);

// Notices — public read
Route::get('/notices', [NoticeController::class, 'index']);
Route::get('/notices/{notice}/pdf', [NoticeController::class, 'pdf']);

// Notices — admin management
Route::middleware(['web', 'auth'])->group(function (): void {
    Route::get('/notices/all', [NoticeController::class, 'all']);
    Route::get('/notices/{notice}/pdf-preview', [NoticeController::class, 'previewPdf']);
    Route::post('/notices', [NoticeController::class, 'store']);
    Route::patch('/notices/{notice}', [NoticeController::class, 'update']);
    Route::patch('/notices/{notice}/activate', [NoticeController::class, 'activate']);
    Route::patch('/notices/{notice}/deactivate', [NoticeController::class, 'deactivate']);
    Route::patch('/notices/{notice}/deactivates-at', [NoticeController::class, 'setDeactivatesAt']);
    Route::delete('/notices/{notice}', [NoticeController::class, 'destroy']);
    Route::post('/notices/{id}/restore', [NoticeController::class, 'restore']);

});

// Events — admin management
Route::middleware(['web', 'auth'])->group(function (): void {
    Route::get('/events/all', [\App\Http\Controllers\EventController::class, 'all']);
    Route::apiResource('events', \App\Http\Controllers\EventController::class)->except(['index']);

    // Placements — admin management
    Route::get('/placements/all', [\App\Http\Controllers\PlacementController::class, 'all']);
    Route::apiResource('placements', \App\Http\Controllers\PlacementController::class)->except(['index']);
});

// Events — public read
Route::get('/events', [\App\Http\Controllers\EventController::class, 'index']);

// Placements — public read
Route::get('/placements', [\App\Http\Controllers\PlacementController::class, 'index']);
