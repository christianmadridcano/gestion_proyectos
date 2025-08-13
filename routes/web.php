<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;

// Ruta raíz: redirige al listado de proyectos
Route::get('/', function () {
    return redirect('/proyectos');
});

// Vista Blade: Listar todos los proyectos (desde BD)
Route::get('/proyectos', [ProyectoController::class, 'listar'])->name('proyectos.index');

// Formulario para crear un nuevo proyecto
Route::get('/proyectos/crear', [ProyectoController::class, 'create'])->name('proyectos.create');

// Guardar un nuevo proyecto (POST)
Route::post('/proyectos', [ProyectoController::class, 'store'])->name('proyectos.store');

// Mostrar detalles de un proyecto específico
Route::get('/proyectos/{id}', [ProyectoController::class, 'showDetalle'])->name('proyectos.show');

// Mostrar formulario para editar un proyecto
Route::get('/proyectos/{id}/editar', [ProyectoController::class, 'edit'])->name('proyectos.edit');

// Guardar cambios de un proyecto (PUT)
Route::put('/proyectos/{id}', [ProyectoController::class, 'update'])->name('proyectos.update');

// Confirmar eliminación (opcional como vista)
Route::get('/proyectos/{id}/eliminar', [ProyectoController::class, 'confirmarEliminar'])->name('proyectos.confirmarEliminar');

// Eliminar proyecto (DELETE)
Route::delete('/proyectos/{id}', [ProyectoController::class, 'destroy'])->name('proyectos.destroy');

// Ruta fallback para manejar errores 404
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

// Ruta para manejar errores 500
Route::get('/error', function () {
    return response()->view('errors.500', [], 500);
})->name('error.500');

// Ruta para manejar errores 403
Route::get('/forbidden', function () {
    return response()->view('errors.403', [], 403);
})->name('error.403');

// Ruta para login
Route::view('/login', 'auth.login')->name('login');
// Ruta para registro
Route::view('/register', 'auth.register')->name('register');

