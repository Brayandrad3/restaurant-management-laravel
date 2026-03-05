@extends('layouts.app')

@section('content')

<h1 class="mb-4" style="margin-top: 30px;"> Editar Plato </h1>

<form action="/platos/update/{{$plato->id}}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" value="{{$plato->nombre}}">
    </div>
    <div class="mb-3">
        <label for="descripcion" class="form-label">Descripcion</label>
        <textarea class="form-control" id="descripcion" name="descripcion">{{$plato->descripcion}}</textarea>
    </div>
    <div class="mb-3">
        <label for="precio" class="form-label">Precio</label>
        <input type="number" class="form-control" id="precio" name="precio" value="{{$plato->precio}}">
    </div>
    <div class="mb-3">
        <label for="calorias" class="form-label">Calorias</label>
        <input type="number" class="form-control" id="calorias" name="calorias" value="{{$plato->calorias}}">
    </div>
    <div class="mb-3">
        <label for="tiempo_preparacion" class="form-label">Tiempo de Preparacion</label>
        <input type="number" class="form-control" id="tiempo_preparacion" name="tiempo_preparacion" value="{{$plato->tiempo_preparacion}}">
    </div>
    <div class="mb-3">
        <label for="disponibilidad" class="form-label">Disponibilidad</label>
        <select name="disponibilidad" id="disponibilidad" class="form-select">
            <option value="{{$plato->disponibilidad}}">{{$plato->disponibilidad}}</option>
            <option value="Disponible">Disponible</option>
            <option value="No Disponible">No Disponible</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="categoria_id" class="form-label">Categoria</label>
        <select name="categoria_id" id="categoria_id" class="form-select">
            @foreach($categorias as $categoria)
            <option value="{{ $categoria->id }}"
                {{ $plato->categoria_id == $categoria->id ? 'selected' : '' }}>
                {{ $categoria->nombre }}
            </option>
            @endforeach
        </select>
    </div>

    <button type=submit class="btn btn-success">Guardar Plato</button>
</form>

@endsection