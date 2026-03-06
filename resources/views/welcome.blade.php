@extends('layouts.app')

@section('content')
    <div class="text-center">
        <h2>🍽️ Bienvenido a Restaurante</h2>
        <p class="lead">Administra el menú de nuestro exquisito restaurante con elegancia y precisión.</p>
        <div class="d-grid gap-2 col-6 mx-auto">
            <a href="/categorias" class="btn btn-success">Gestionar Categorías</a>
            <a href="/platos" class="btn btn-success">Gestionar Platos</a>
        </div>
    </div>
@endsection