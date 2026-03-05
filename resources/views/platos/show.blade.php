@extends('layouts.app')

@section('content')

    <div class="container">
        <h1 class="text-center my-4">Detalles de Plato</h1>
        <div class="row">
            <div class="col-md-6">
                <img src="https://cuidateplus.marca.com/sites/default/files/styles/natural/public/cms/plato.jpg.webp?itok=d3CNJZp-" alt="menu" class="img-fluid w-100" style="max-width: 300px; margin: 0 auto; display: block;">
            </div>
            <div class="col-md-6">
                <h2 class="pb-4">{{$plato->nombre}}</h2>
                <p><strong>Descripcion: </strong>{{$plato->descripcion}}</p>
                <p><strong>precio: </strong>{{$plato->precio}}</p>
                <p><strong>calorias: </strong>{{$plato->calorias}}</p>
                <p><strong>Tiempo de preparacion: </strong>{{$plato->tiempo_preparacion}}</p>
                <p><strong>Disponibilidad: </strong>{{$plato->disponibilidad}}</p>
                <p><strong>Caregoria: </strong>{{$plato->categoria->nombre}}</p>
            </div>
        </div>
    </div>

@endsection