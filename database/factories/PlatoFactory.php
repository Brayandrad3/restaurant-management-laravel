<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Categoria;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Plato>
 */
class PlatoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'nombre' => $this->faker->randomElement([
                'Hamburguesa BBQ',
                'Pizza Hawaiana',
                'Patacón con carne',
                'Arroz con pollo',
                'Pasta carbonara',
                'Ensalada César',
                'Sushi roll',
                'Tacos mexicanos',
                'Pollo asado',
                'Churrasco'
            ]),

            'descripcion' => $this->faker->sentence(),

            'precio' => $this->faker->numberBetween(12000, 50000),

            'calorias' => $this->faker->numberBetween(200, 1200),

            'tiempo_preparacion' => $this->faker->numberBetween(10, 40),

            'disponibilidad' => $this->faker->randomElement([
                'Disponible',
                'No Disponible'
            ]),

            'categoria_id' => Categoria::inRandomOrder()->first()->id
        ];
    }
}
