<h1>Crear Tarea</h1>

<form action="{{ route('tareas.guardar') }}" method="POST">
    @csrf

    <input type="text" name="titulo" placeholder="Título">
    <br><br>

    <textarea name="descripcion" placeholder="Descripción"></textarea>
    <br><br>

    <button type="submit">Guardar</button>
</form>