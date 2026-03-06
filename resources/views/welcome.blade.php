<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🍽️ Restaurante - Gestión de Menú</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="https://cdn-icons-png.flaticon.com/512/9418/9418626.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Lora:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            color: #2c3e50;
            line-height: 1.6;
        }

        /* Navbar */
        .navbar {
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 1rem 0;
        }
        .navbar-brand {
            font-family: 'Lora', serif;
            font-weight: 700;
            color: #1abc9c !important;
            font-size: 1.8rem;
        }
        .navbar-nav .nav-link {
            color: #2c3e50 !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: color 0.3s ease;
            position: relative;
        }
        .navbar-nav .nav-link:hover { color: #1abc9c !important; }
        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px; left: 0;
            width: 0; height: 2px;
            background: #1abc9c;
            transition: width 0.3s ease;
        }
        .navbar-nav .nav-link:hover::after { width: 100%; }

        /* Footer */
        footer {
            background: #f8f9fa;
            color: #2c3e50;
            margin-top: 4rem;
            padding: 2rem 0;
            border-top: 1px solid #ecf0f1;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.04);
            text-align: center;
            font-weight: 500;
            font-size: 0.95rem;
        }

        /* Hero */
        .landing-hero {
            text-align: center;
            padding: 5rem 1rem 3rem;
        }
        .hero-badge {
            display: inline-block;
            background: rgba(26,188,156,0.12);
            color: #1abc9c;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 0.4rem 1.2rem;
            border-radius: 50px;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(26,188,156,0.25);
        }
        .hero-title {
            font-family: 'Lora', serif;
            font-size: clamp(2.8rem, 6vw, 4.5rem);
            font-weight: 700;
            line-height: 1.15;
            color: #2c3e50;
            margin-bottom: 1.5rem;
        }
        .hero-accent {
            color: #1abc9c;
            position: relative;
            display: inline-block;
        }
        .hero-accent::after {
            content: '';
            position: absolute;
            bottom: 4px; left: 0;
            width: 100%; height: 4px;
            background: linear-gradient(90deg, #1abc9c, #16a085);
            border-radius: 2px;
            opacity: 0.4;
        }
        .hero-subtitle {
            font-size: 1.15rem;
            color: #7f8c8d;
            line-height: 1.8;
            max-width: 480px;
            margin: 0 auto 2.5rem;
        }

        /* Botón hero */
        .hero-actions { margin-bottom: 2.5rem; }
        .btn-hero {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-hero-primary {
            background: linear-gradient(135deg, #1abc9c 0%, #16a085 100%);
            color: white;
            box-shadow: 0 6px 24px rgba(26,188,156,0.35);
        }
        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(26,188,156,0.45);
            color: white;
        }
        .btn-icon { transition: transform 0.3s ease; }
        .btn-hero-primary:hover .btn-icon { transform: translateX(4px); }

        /* Pills */
        .hero-features {
            display: flex;
            justify-content: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .feature-pill {
            background: #ffffff;
            border: 1px solid #ecf0f1;
            color: #7f8c8d;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        /* Cards */
        .landing-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            max-width: 900px;
            margin: 3rem auto 0;
            padding: 0 1rem;
        }
        .info-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 2rem 1.75rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 1px solid #f0f0f0;
            transition: all 0.3s ease;
            text-align: center;
        }
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 32px rgba(26,188,156,0.12);
            border-color: rgba(26,188,156,0.2);
        }
        .card-icon { font-size: 2.2rem; margin-bottom: 1rem; }
        .info-card h3 {
            font-family: 'Lora', serif;
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.6rem;
        }
        .info-card p {
            font-size: 0.92rem;
            color: #95a5a6;
            line-height: 1.7;
            margin: 0;
        }

        a { color: #1abc9c; text-decoration: none; }
        a:hover { color: #16a085; }

        @media (max-width: 768px) {
            .landing-hero { padding: 3rem 1rem 2rem; }
            .landing-cards { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">🍽️ Restaurante</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4" style="min-height: 80vh">

        <div class="landing-hero">
            <div class="hero-badge">✦ Sistema de Gestión</div>
            <h1 class="hero-title">Bienvenido a<br><span class="hero-accent">Restaurante</span></h1>
            <p class="hero-subtitle">Administra el menú de tu restaurante con elegancia.<br>Categorías, platos y todo bajo control.</p>

            <div class="hero-actions">
                <a href="/login" class="btn-hero btn-hero-primary">
                    <span class="btn-icon">→</span> Acceder al Panel
                </a>
            </div>

            <div class="hero-features">
                <div class="feature-pill">🗂️ Categorías</div>
                <div class="feature-pill">🍽️ Platos</div>
                <div class="feature-pill">✏️ CRUD Completo</div>
            </div>
        </div>

        <div class="landing-cards">
            <div class="info-card">
                <div class="card-icon">🗂️</div>
                <h3>Categorías</h3>
                <p>Organiza tu menú en categorías claras: entradas, platos principales, postres y más.</p>
            </div>
            <div class="info-card">
                <div class="card-icon">🍽️</div>
                <h3>Platos</h3>
                <p>Gestiona cada plato con nombre, descripción, precio e imagen. Simple y rápido.</p>
            </div>
            <div class="info-card">
                <div class="card-icon">⚡</div>
                <h3>Tiempo real</h3>
                <p>Los cambios se reflejan al instante. Añade, edita o elimina en cualquier momento.</p>
            </div>
        </div>

    </div>

    <footer>
        <p>&copy; {{ date('Y') }} Restaurante - Gestión de Menú con Laravel. Todos los derechos reservados.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>