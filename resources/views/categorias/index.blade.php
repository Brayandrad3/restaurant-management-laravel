@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
<a href="/" class="btn btn-secondary" >Volver al Inicio</a>
<h1 class="mb-4" style="margin-top: 30px;"> Lista de Categorias </h1>
<a href="/categorias/create" class="btn btn-success ">Nueva Categoria</a>

<table class="table table-bordered table-striped table-secondary " style="margin-top: 20px;">
    <thead class="table-dark text-white">
        <tr>
            <th>Nombre</th>
            <th>Tipo de Comida</th>
            <th>Código</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categorias as $categoria)
        <tr>
            <td>{{$categoria->nombre}}</td>
            <td>{{$categoria->tipo_comida}}</td>
            <td>{{$categoria->codigo}}</td>
            <td>{{$categoria->estado}}</td>
            <td>
                <a href="categorias/show/{{$categoria->id}}" class="btn btn-info">Ver</a>
                <a href="categorias/edit/{{$categoria->id}}" class="btn btn-success">Editar</a>
                <form action="categorias/delete/{{$categoria->id}}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar este empleado?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection