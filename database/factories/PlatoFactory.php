<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Categoria;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Plato>
 */
class PlatoFactory extends Factory
{
    public function definition(): array
    {
        return [

            'nombre' => $this->faker->words(2, true),

            'descripcion' => $this->faker->sentence(10),

            'precio' => $this->faker->numberBetween(8000, 50000),

            'calorias' => $this->faker->numberBetween(200, 1500),

            'tiempo_preparacion' => $this->faker->numberBetween(5, 45),

            'disponibilidad' => $this->faker->randomElement([
                'Disponible',
                'No Disponible'
            ]),

            'categoria_id' => Categoria::inRandomOrder()->first()->id ?? Categoria::factory(),
        ];
    }
}
