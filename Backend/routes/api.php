<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\GuideController;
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
    Route::get('/me', [AuthController::class, 'me']);});
Route::post('/reservations', [ReservationController::class, 'store']);
Route::put('/utilisateurs/{id}', [UtilisateurController::class, 'update']);
Route::delete('/utilisateurs/{id}', [UtilisateurController::class, 'destroy']);
Route::get('/utilisateurs/{id}', [UtilisateurController::class, 'show']);



Route::middleware('auth:sanctum')->group(function () {

    Route::get('/guides', [GuideController::class, 'index']);
    Route::post('/guides', [GuideController::class, 'store']);
    Route::get('/guides/{id}', [GuideController::class, 'show']);
    Route::delete('/guides/{id}', [GuideController::class, 'destroy']);

});