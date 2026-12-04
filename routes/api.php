<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParticipanteController;
use App\Http\Controllers\PremioController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/participantes', [ParticipanteController::class, 'index']);
    Route::post('/participantes', [ParticipanteController::class, 'store']);
    Route::put('/participantes/{id}', [ParticipanteController::class, 'update']);
    Route::delete('/participantes/{id}', [ParticipanteController::class, 'destroy']);

    Route::get('/premios', [PremioController::class, 'index']);
});
