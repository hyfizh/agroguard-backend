<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DetectionController;

Route::post('/detection', [DetectionController::class, 'store']);
Route::get('/history', [DetectionController::class, 'history']);