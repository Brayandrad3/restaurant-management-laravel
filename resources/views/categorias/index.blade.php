<x-app-layout>


    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="container">




        <a href="/" class="btn btn-secondary">Volver al Inicio</a>
        <h1 class="mb-4" style="margin-top: 30px;"> Lista de Categorias </h1>
        <a href="/categorias/create" class="btn btn-success ">Nueva Categoria</a>

        <div class="search-container">
            <input type="text" id="searchInput" class="search-input" placeholder="🔍 Buscar categorías...">
        </div>

        <table class="table table-bordered table-striped table-secondary " style="margin-top: 20px;" id="tablaCategoras">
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
    </div>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tabla = document.getElementById('tablaCategoras');
            const filas = tabla.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            Array.from(filas).forEach(fila => {
                const texto = fila.textContent.toLowerCase();
                fila.style.display = texto.includes(searchTerm) ? '' : 'none';
            });
        });
    </script>

</x-app-layout>