<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegisterAPIController;
use App\Http\Controllers\Api\AuthAPIController;
Route::post('/register-partenaire', [RegisterAPIController::class, 'registerPartenaire']);
Route::post('/login', [AuthAPIController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

  Route::get('/logout', [AuthAPIController::class, 'logout']);

});

Route::post('/forgot-password', [AuthAPIController::class, 'forgot_password']);
Route::post('/reset-password', [AuthAPIController::class, 'reset_password']);