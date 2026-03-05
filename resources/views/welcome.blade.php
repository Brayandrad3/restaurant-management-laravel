@extends('layouts.app')

@section('content')
    <div class="text-center">
        <h2>Bienvenido, ¿Qué deseas hacer hoy?</h2>
        <p class="lead">Utiliza el menú para navegar por las diferentes secciones del sistema.</p>
        <div class="d-grid gap-2 col-6 mx-auto">
            <a href="/categorias" class="btn btn-success">Gestionar Categorias</a>
            <a href="/platos" class="btn btn-success">Gestionar platos</a>
        </div>
    </div>
@endsection