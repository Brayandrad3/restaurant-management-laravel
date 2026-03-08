<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <style>
        .dash-wrapper {
            padding: 2.5rem 1rem;
            max-width: 1100px;
            margin: 0 auto;
            font-family: 'Poppins', sans-serif;
        }

        /* Bienvenida */
        .dash-welcome {
            margin-bottom: 2.5rem;
        }
        .dash-welcome .welcome-badge {
            display: inline-block;
            background: rgba(26,188,156,0.12);
            color: #1abc9c;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 0.35rem 1rem;
            border-radius: 50px;
            border: 1px solid rgba(26,188,156,0.25);
            margin-bottom: 0.75rem;
        }
        .dash-welcome h1 {
            font-family: 'Lora', serif;
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            margin: 0 0 0.4rem;
        }
        .dash-welcome h1 span { color: #1abc9c; }
        .dash-welcome p {
            color: #95a5a6;
            font-size: 0.95rem;
            margin: 0;
        }

        /* Stat cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2.5rem;
        }
        .stat-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 1.75rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(26,188,156,0.12);
            border-color: rgba(26,188,156,0.2);
        }
        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            flex-shrink: 0;
        }
        .stat-icon.green { background: rgba(26,188,156,0.12); }
        .stat-icon.blue  { background: rgba(52,152,219,0.12); }
        .stat-info .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            line-height: 1;
            margin-bottom: 0.25rem;
        }
        .stat-info .stat-label {
            font-size: 0.85rem;
            color: #95a5a6;
            font-weight: 500;
        }

        /* Accesos directos */
        .section-title {
            font-family: 'Lora', serif;
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1.25rem;
        }
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
        }
        .action-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 1.75rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 1px solid #f0f0f0;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        .action-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(26,188,156,0.12);
            border-color: rgba(26,188,156,0.25);
            color: inherit;
        }
        .action-card-icon {
            font-size: 2rem;
        }
        .action-card h3 {
            font-family: 'Lora', serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
        }
        .action-card p {
            font-size: 0.85rem;
            color: #95a5a6;
            margin: 0;
            line-height: 1.6;
        }
        .action-card .action-link {
            font-size: 0.85rem;
            font-weight: 600;
            color: #1abc9c;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            margin-top: auto;
        }
        .action-card:hover .action-link { gap: 0.6rem; }

        @media (max-width: 768px) {
            .dash-wrapper { padding: 1.5rem 1rem; }
            .dash-welcome h1 { font-size: 1.6rem; }
        }
    </style>

    <div class="dash-wrapper">

        {{-- Bienvenida --}}
        <div class="dash-welcome">
            <div class="welcome-badge">✦ Panel de control</div>
            <h1>Hola, <span>{{ Auth::user()->name }}</span> 👋</h1>
            <p>Aquí tienes un resumen rápido del estado del menú.</p>
        </div>

        {{-- Contadores --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon green">🗂️</div>
                <div class="stat-info">
                    <div class="stat-number">{{ $totalCategorias }}</div>
                    <div class="stat-label">Categorías registradas</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue">🍽️</div>
                <div class="stat-info">
                    <div class="stat-number">{{ $totalPlatos }}</div>
                    <div class="stat-label">Platos en el menú</div>
                </div>
            </div>
        </div>

        {{-- Accesos directos --}}
        <div class="section-title">Accesos rápidos</div>
        <div class="actions-grid">
            <a href="/categorias" class="action-card">
                <div class="action-card-icon">🗂️</div>
                <h3>Categorías</h3>
                <p>Consulta, crea, edita o elimina las categorías del menú.</p>
                <span class="action-link">Ir a categorías →</span>
            </a>
            <a href="/categorias/create" class="action-card">
                <div class="action-card-icon">➕</div>
                <h3>Nueva categoría</h3>
                <p>Añade una nueva categoría al menú rápidamente.</p>
                <span class="action-link">Crear →</span>
            </a>
            <a href="/platos" class="action-card">
                <div class="action-card-icon">🍽️</div>
                <h3>Platos</h3>
                <p>Gestiona todos los platos registrados en el sistema.</p>
                <span class="action-link">Ir a platos →</span>
            </a>
            <a href="/platos/create" class="action-card">
                <div class="action-card-icon">🍳</div>
                <h3>Nuevo plato</h3>
                <p>Añade un nuevo plato con nombre, precio e imagen.</p>
                <span class="action-link">Crear →</span>
            </a>
        </div>

    </div>

</x-app-layout>