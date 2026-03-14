<?php

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function (): JsonResponse {
    return response()->json([
        'name' => config('app.name'),
        'status' => 'backend-running',
        'message' => 'VCET backend is running.',
        'frontend' => 'https://vcet-edu-in.vercel.app/',
        'api' => url('/api'),
        'health' => url('/up'),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
