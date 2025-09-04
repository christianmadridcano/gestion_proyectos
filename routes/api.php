<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProyectoController;

// autenticación (públicas)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// protegidas con el guard api (JWT)
Route::middleware('auth:api')->group(function () {
    Route::get('/perfil',  [AuthController::class, 'perfil']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // API REST (JSON puros) — cumplen la rúbrica (201/200/204 y 404)
    Route::get   ('/proyectos',              [ProyectoController::class, 'index']);        // 200, [] si vacío
    Route::get   ('/proyectos/{id}',         [ProyectoController::class, 'show']);         // 200 / 404
    Route::post  ('/proyectos',              [ProyectoController::class, 'storeApi']);     // 201
    Route::match (['put','patch'], '/proyectos/{id}', [ProyectoController::class, 'updateApi']); // 200 / 404
    Route::delete('/proyectos/{id}',         [ProyectoController::class, 'destroyApi']);   // 204 / 404
});
