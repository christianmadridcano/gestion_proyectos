<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProyectoController;

// autenticación
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// protegidas con el guard api (JWT)
Route::middleware('auth:api')->group(function () {
    Route::get('/perfil',  [AuthController::class, 'perfil']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/proyectos',         [ProyectoController::class, 'index']);
    Route::get('/proyectos/{id}',    [ProyectoController::class, 'show']);
    Route::post('/proyectos',        [ProyectoController::class, 'store']);
    Route::put('/proyectos/{id}',    [ProyectoController::class, 'update']);
    Route::delete('/proyectos/{id}', [ProyectoController::class, 'destroy']);
});
