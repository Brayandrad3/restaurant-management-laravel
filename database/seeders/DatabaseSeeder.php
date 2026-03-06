<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Plato;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Definir categorías específicas
        $categorias = [
            [
                'nombre' => 'Comida Rápida',
                'descripcion' => 'Deliciosa comida lista en minutos',
                'tipo_comida' => 'Comida Rápida',
                'codigo' => 'CAT001',
                'estado' => 'Activo'
            ],
            [
                'nombre' => 'Platos Principales',
                'descripcion' => 'Nuestros mejores platos',
                'tipo_comida' => 'Comida Típica',
                'codigo' => 'CAT002',
                'estado' => 'Activo'
            ],
            [
                'nombre' => 'Bebidas',
                'descripcion' => 'Refrescantes bebidas',
                'tipo_comida' => 'Bebidas',
                'codigo' => 'CAT003',
                'estado' => 'Activo'
            ],
            [
                'nombre' => 'Postres',
                'descripcion' => 'Dulces delicias',
                'tipo_comida' => 'Postres',
                'codigo' => 'CAT004',
                'estado' => 'Activo'
            ],
            [
                'nombre' => 'Entradas',
                'descripcion' => 'Para abrir el apetito',
                'tipo_comida' => 'Comida Típica',
                'codigo' => 'CAT005',
                'estado' => 'Activo'
            ],
            [
                'nombre' => 'Ensaladas',
                'descripcion' => 'Opciones saludables',
                'tipo_comida' => 'Vegetariano',
                'codigo' => 'CAT006',
                'estado' => 'Activo'
            ],
        ];

        // Crear categorías
        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }

        // Crear 100 platos aleatorios
        Plato::factory(100)->create();
    }
}
