<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;

// Ruta raíz: redirige al listado de proyectos
Route::get('/', function () {
    return redirect('/proyectos');
});

// Vistas Blade (CRUD Web)
Route::get('/proyectos', [ProyectoController::class, 'listar'])->name('proyectos.index');
Route::get('/proyectos/crear', [ProyectoController::class, 'create'])->name('proyectos.create');
Route::post('/proyectos', [ProyectoController::class, 'store'])->name('proyectos.store');
Route::get('/proyectos/{id}', [ProyectoController::class, 'showDetalle'])->name('proyectos.show');
Route::get('/proyectos/{id}/editar', [ProyectoController::class, 'edit'])->name('proyectos.edit');
Route::put('/proyectos/{id}', [ProyectoController::class, 'update'])->name('proyectos.update');
Route::get('/proyectos/{id}/eliminar', [ProyectoController::class, 'confirmarEliminar'])->name('proyectos.confirmarEliminar');
Route::delete('/proyectos/{id}', [ProyectoController::class, 'destroy'])->name('proyectos.destroy');

// Rutas de vistas de auth (no interfieren con /api/*)
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// Fallback Web que NO atrapa /api/*
Route::get('/{any}', function () {
    return response()->view('errors.404', [], 404);
})->where('any', '^(?!api).*$');
