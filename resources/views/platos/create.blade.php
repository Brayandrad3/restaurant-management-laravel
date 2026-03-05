@extends('layouts.app')

@section('content') 

    <h1 class="mb-4" style="margin-top: 30px;"> Crear Nuevo Plato </h1>

    <form action="/platos/store" method="POST">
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
            <label for="precio" class="form-label">Precio</label>
            <input type="number" class="form-control" id="precio" name="precio" required>
        </div>
        <div class="mb-3">
            <label for="calorias" class="form-label">Calorias</label>
            <input type="number" class="form-control" id="calorias" name="calorias" required>
        </div>
        <div class="mb-3">
            <label for="tiempo_preparacion" class="form-label">Tiempo de Preparacion</label>
            <input type="number" class="form-control" id="tiempo_preparacion" name="tiempo_preparacion" required>
        </div>
        <div class="mb-3">
            <label for="disponibilidad" class="form-label">Disponibilidad</label>
            <select name="disponibilidad" id="disponibilidad" class="form-select">
                <option value="">Ingrese el estado del plato</option>
                <option value="Disponible">Disponible</option>
                <option value="No Disponible">No Disponible</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="categoria_id" class="form-label">Categoria</label>
            <select name="categoria_id" id="categoria_id" class="form-select">
                <option value="">Seleccione una categoria</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                @endforeach
            </select>
        </div>

        <button type=submit class ="btn btn-success">Guardar Plato</button>
    </form>


@endsection