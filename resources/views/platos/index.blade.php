@extends('layouts.app')

@section('content')

    
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
<a href="/" class="btn btn-secondary" >Volver al Inicio</a>
<h1 class="mb-4" style="margin-top: 30px;"> Lista de Platos </h1>
<a href="platos/create" class="btn btn-success">Nuevo Plato</a>

<div class="search-container">
    <input type="text" id="searchInput" class="search-input" placeholder="🔍 Buscar platos...">
</div>

<table class="table table-bordered table-striped table-secondary " style="margin-top: 20px;" id="tablaPlatos">
    <thead class="table-dark text-white">
        <tr>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Calorias</th>
            <th>Disponibilidad</th>
            <th>Catgoria</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($platos as $plato)
        <tr>
            <td>{{$plato->nombre}}</td>
            <td>{{$plato->precio}}</td>
            <td>{{$plato->calorias}}</td>
            <td>{{$plato->disponibilidad}}</td>
            <td>{{$plato->categoria->nombre}}</td>
            <td>
                <a href="/platos/show/{{$plato->id}}" class="btn btn-info">Ver</a>
                <a href="/platos/edit/{{$plato->id}}" class="btn btn-success">Editar</a>
                <form action="/platos/delete/{{$plato->id}}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar este empleado?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const tabla = document.getElementById('tablaPlatos');
        const filas = tabla.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
        
        Array.from(filas).forEach(fila => {
            const texto = fila.textContent.toLowerCase();
            fila.style.display = texto.includes(searchTerm) ? '' : 'none';
        });
    });
</script>

@endsection