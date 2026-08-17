<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

     Route::get('/health', [HealthController::class, 'check']);

     Route::prefix('auth')->group(function () {
          Route::post('/register', [AuthController::class, 'register']);
     });
});
