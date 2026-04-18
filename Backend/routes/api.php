<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|-----------------------------
| AUTH ROUTES (PUBLIC)
|-----------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|-----------------------------
| PROTECTED ROUTES (SANCTUM)
|-----------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // user connecté
    Route::get('/me', [AuthController::class, 'me']);

});