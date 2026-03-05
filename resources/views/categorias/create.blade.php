@extends('layouts.app')

@section('content')

    <h1 class="mb-4" style="margin-top: 30px;"> Crear Nueva Categoria </h1>

    <form action="/categorias/store" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripcion</label>
            <textarea class="form-control" id="descripcion" name="descripcion" required></textarea>
        </div>
        <div class="mb-3">
            <label for="tipo_comida" class="form-label">Tipo de Comida</label>
            <input type="text" class="form-control" id="tipo_comida" name="tipo_comida" required>
        </div>
        <div class="mb-3">
            <label for="codigo" class="form-label">Codigo</label>
            <input type="number" class="form-control" id="codigo" name="codigo" required>
        </div>
        <div class="mb-3">
            <label for="estado" class="form-label">Estado</label>
            <select name="estado" id="estado" class="form-select">
                <option value="">Ingrese el estado de la categoria</option>
                <option value="Activo">Activo</option>
                <option value="Inactivo">Inactivo</option>
            </select>
        </div>

        <button type=submit class ="btn btn-success">Guardar Categoria</button>
    </form>


@endsection