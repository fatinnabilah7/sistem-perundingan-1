<?php
// FILE: routes/api.php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// 1. CHANGE THIS to import the correct controller
use App\Http\Controllers\Pmo\SenggaraController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// 2. CHANGE THIS to point to the correct controller and method
Route::post('/fetch-agencies', [SenggaraController::class, 'fetchAgensi']);

Route::get('/agensi-by-kementerian/{kod_kem}', [SenggaraController::class, 'fetchAgensiApi']);