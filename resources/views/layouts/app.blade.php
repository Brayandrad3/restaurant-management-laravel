<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion De Menú</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Flavicon -->
    <link rel="shortcut icon" href="https://cdn-icons-png.flaticon.com/512/9418/9418626.png" type="image/x-icon">
</head>
<body>

    <header class="bg-dark text-white text-center py-3" style="margin-bottom: 20px;">
        <h1>CRUD de Menú con Laravel</h1>
        <div class="container">
    </header>

    <div class="container py-4" style="min-height: 80vh">
        @yield('content')
    </div>
    

    <footer>
        <div class="bg-dark text-white text-center py-3">
            <p>&copy; {{ date('Y') }} Gestion de menú Laravel. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>