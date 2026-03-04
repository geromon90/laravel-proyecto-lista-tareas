<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Se agrega el modelo Tarea
use App\Models\Tarea;

class TareaControlador extends Controller
{
    // Indice de tarea
    public function inicio()
    {
        $tareas = Tarea::latest()->get();
        return view('tareas.inicio', compact('tareas'));
    }


    // Creacion de tarea
    public function crear()
    {
        return view('tareas.crear');
    }


    // Peticion para guardar tarea
    public function guardar(Request $pedido)
    {
        Tarea::create($pedido->validate([
            'titulo' => 'required|string|max:150',
            'descripcion' => 'nullable|string'
        ]));
        return redirect()->route('tareas.inicio');
    }
}
