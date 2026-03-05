<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Categoria>
 */
class CategoriaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->unique()->randomElement([
                'Entradas',
                'Platos Fuertes',
                'Postres',
                'Bebidas',
                'Comida Rápida',
                'Vegetariano',
                'Parrilla',
                'Mariscos'
            ]),

            'descripcion' => $this->faker->sentence()
        ];
    }
}
