<?php

use App\Http\Controllers\AdmissionEnquiryController;
use Illuminate\Support\Facades\Route;

Route::post('/enquiries', [AdmissionEnquiryController::class, 'store']);
Route::get('/enquiries', [AdmissionEnquiryController::class, 'index']);
