

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\MovieSeriesController;



// --- RUTAS DE PERSONAJES ---

// Obtener todos los personajes
Route::get('/personajes', [CharacterController::class, 'index']);

// Crear un nuevo personaje
Route::post('/personajes', [CharacterController::class, 'store']);

// Ver un personaje específico por su ID
Route::get('/personajes/{id}', [CharacterController::class, 'show']);

// Actualizar un personaje existente
Route::put('/personajes/{id}', [CharacterController::class, 'update']);

// Eliminar un personaje
Route::delete('/personajes/{id}', [CharacterController::class, 'destroy']);


// --- RUTAS DE PRODUCCIONES (Películas/Series) ---

// Crear una nueva película o serie
Route::post('/producciones', [MovieSeriesController::class, 'store']);

// Obtener todas las producciones
Route::get('/producciones', [MovieSeriesController::class, 'index']);