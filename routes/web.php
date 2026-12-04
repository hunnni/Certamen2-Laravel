<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\WebRifaController;
use App\Http\Controllers\WebBusquedaController;
use App\Http\Controllers\WebComprobanteController;


Route::get('/', [WebAuthController::class, 'mostrarLogin']);

Route::post('/login', [WebAuthController::class, 'login']);

Route::get('/rifa', [WebRifaController::class, 'index']);


Route::middleware('auth')->group(function () {

Route::post('/rifa/agregar', [WebRifaController::class, 'agregar']);

Route::post('/rifa/quitar', [WebRifaController::class, 'quitar']);

Route::get('/buscar', [WebBusquedaController::class, 'index']);

Route::get('/subir-comprobante', [WebComprobanteController::class, 'mostrarFormulario']);

Route::post('/subir-comprobante', [WebComprobanteController::class, 'subir']);

Route::get('/ver-comprobantes', [WebComprobanteController::class, 'verComprobantes']);

    Route::get('/panel', function () {
        return view('panel');
    });

    Route::post('/logout', [WebAuthController::class, 'logout']);

});
