<?php

use Illuminate\Support\Facades\Route;

// Llamar al controlador
use App\Http\Controllers\TareaControlador;

// Ruta para inicio
Route::get('/', [TareaControlador::class, 'inicio'])->name('tareas.inicio');

// Ruta para crear
Route::get('/tareas/crear', [TareaControlador::class, 'crear'])->name('tareas.crear');

// Ruta para guardar
Route::post('/tareas', [TareaControlador::class, 'guardar'])->name('tareas.guardar');