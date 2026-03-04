<h1>Lista de Tareas</h1>

<a href="{{ route('tareas.crear') }}">Crear nueva tarea</a>

@foreach($tareas as $tarea)
<div>
    <h3>{{ $tarea->titulo }}</h3>
    <p>{{ $tarea->descripcion }}</p>
</div>
@endforeach