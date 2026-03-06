<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurante  - Gestión de Menú</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Flavicon -->
    <link rel="shortcut icon" href="https://cdn-icons-png.flaticon.com/512/9418/9418626.png" type="image/x-icon">
    <style>
        /* Nuevo Estilo - Minimalista y Moderno para Restaurante */

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Lora:wght@400;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            color: #2c3e50;
            line-height: 1.6;
        }

        /* Navbar */
        .navbar {
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-family: 'Lora', serif;
            font-weight: 700;
            color: #1abc9c !important;
            font-size: 1.8rem;
            letter-spacing: 0.5px;
        }

        .navbar-nav .nav-link {
            color: #2c3e50 !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: color 0.3s ease;
            position: relative;
        }

        .navbar-nav .nav-link:hover {
            color: #1abc9c !important;
        }

        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #1abc9c;
            transition: width 0.3s ease;
        }

        .navbar-nav .nav-link:hover::after {
            width: 100%;
        }

        /* Footer */
        footer {
            background: #f8f9fa;
            color: #2c3e50;
            margin-top: 4rem;
            padding: 2rem 0;
            border-top: 1px solid #ecf0f1;
            box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.04);
        }

        footer p {
            margin: 0;
            font-weight: 500;
            letter-spacing: 0.5px;
            font-size: 0.95rem;
        }

        /* Botones */
        .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 0.7rem 1.5rem;
            transition: all 0.3s ease;
            border: none;
            text-transform: capitalize;
            letter-spacing: 0.5px;
            display: inline-block;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        }

        .btn-success {
            background: #1abc9c;
            color: white;
        }

        .btn-success:hover {
            background: #16a085;
            color: white;
        }

        .btn-info {
            background: #3498db;
            color: white;
        }

        .btn-info:hover {
            background: #2980b9;
            color: white;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
            color: white;
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
            color: white;
        }

        /* Tablas */
        .table {
            background: #ffffff;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-top: 2rem;
        }

        .table thead {
            background: linear-gradient(135deg, #1abc9c 0%, #16a085 100%);
            color: #ffffff;
        }

        .table thead th {
            padding: 1.2rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            border: none;
        }

        .table tbody td {
            padding: 1rem 1.2rem;
            border-bottom: 1px solid #ecf0f1;
            vertical-align: middle;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: #f0fdf9;
            transform: scale(1.01);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Formularios */
        form {
            background: #ffffff;
            border-radius: 12px;
            padding: 2.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin: 2rem auto 0;
            max-width: 600px;
        }

        /* Formularios en filas de tabla */
        td form {
            background: transparent;
            border-radius: 0;
            padding: 0;
            box-shadow: none;
            margin-top: 0;
            display: inline-block;
            margin: 0 2px;
        }

        td form button {
            padding: 0.7rem 1.5rem;
            font-size: 0.875rem;
            margin: 0;
        }

        form h1 {
            text-align: center;
            margin-bottom: 2.5rem;
            color: #2c3e50;
            font-family: 'Lora', serif;
            font-size: 2rem;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.6rem;
            color: #2c3e50;
            font-weight: 600;
            text-transform: capitalize;
            font-size: 0.95rem;
        }

        .form-control,
        .form-select {
            width: 100%;
            padding: 0.9rem 1rem;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            color: #2c3e50;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            outline: none;
            border-color: #1abc9c;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(26, 188, 156, 0.1);
        }

        .form-control::placeholder {
            color: #bdc3c7;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        form button[type="submit"] {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #1abc9c 0%, #16a085 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
        }

        form button[type="submit"]:hover {
            background: linear-gradient(135deg, #16a085 0%, #138d75 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26, 188, 156, 0.3);
        }

        /* Botones en formularios dentro de tablas */
        td form button[type="submit"] {
            width: auto;
            padding: 0.7rem 1.5rem;
            margin-top: 0;
            font-size: 0.875rem;
            text-transform: capitalize;
            letter-spacing: 0;
        }

        td form button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(26, 188, 156, 0.2);
        }

        /* Alertas */
        .alert {
            border-radius: 8px;
            border: none;
            padding: 1rem 1.2rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        /* Títulos */
        h1, h2 {
            font-family: 'Lora', serif;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: 700;
        }

        h2 {
            font-size: 1.8rem;
            font-weight: 600;
        }

        /* Contenedor principal */
        .container {
            background: transparent;
            border-radius: 0;
            padding: 2rem;
            box-shadow: none;
            border: none;
            margin-top: 0;
        }

        /* Barra de búsqueda en tablas */
        .search-container {
            margin-top: 2rem;
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .search-input {
            flex: 1;
            padding: 0.9rem 1rem;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            color: #2c3e50;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: #1abc9c;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(26, 188, 156, 0.1);
        }

        .search-input::placeholder {
            color: #bdc3c7;
        }

        /* Imágenes */
        .img-fluid {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .img-fluid:hover {
            transform: scale(1.05);
        }

        /* Enlaces */
        a {
            color: #1abc9c;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #16a085;
        }

        /* Utilidades */
        .text-center {
            text-align: center;
        }

        .lead {
            font-size: 1.2rem;
            color: #7f8c8d;
            margin-bottom: 2rem;
        }

        .d-grid {
            display: grid;
            gap: 1rem;
        }

        .col-6 {
            max-width: 50%;
        }

        @media (max-width: 768px) {
            .col-6 {
                max-width: 100%;
            }

            form {
                padding: 1.5rem;
                max-width: 100%;
            }

            h1 {
                font-size: 2rem;
            }
        }
        
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">🍽️ Restaurante</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Inicio</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="/categorias">Categorías</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/platos">Platos</a>
                    </li> -->
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4" style="min-height: 80vh">
        @yield('content')
    </div>


    <footer class="footer">
        <div class="text-center py-3">
            <p>&copy; {{ date('Y') }} Restaurante - Gestión de Menú con Laravel. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>