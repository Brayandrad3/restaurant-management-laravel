@extends('layouts.app')

@section('content')

    <div class="container">
        <h1 class="text-center my-4">Detalles de Categoria</h1>
        <div class="row">
            <div class="col-md-6">
                <img src="https://www.asei.asso.fr/sites/default/files/styles/basic_page_slider/public/2020-12/menus_0_1.jpg?itok=vxMFBuwX" alt="menu" class="img-fluid w-100" style="max-width: 300px; margin: 0 auto; display: block;">
            </div>
            <div class="col-md-6">
                <h2 class="pb-4">{{$categorias->nombre}}</h2>
                <p><strong>Descripcion: </strong>{{$categorias->descripcion}}</p>
                <p><strong>Tipo de Comida: </strong>{{$categorias->tipo_comida}}</p>
                <p><strong>Codigo: </strong>{{$categorias->codigo}}</p>
                <p><strong>Estado: </strong>{{$categorias->estado}}</p>
            </div>
        </div>
    </div>

@endsection