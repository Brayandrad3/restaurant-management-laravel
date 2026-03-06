<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Categoria>
 */
class CategoriaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->words(2, true),

            'descripcion' => $this->faker->sentence(8),

            'tipo_comida' => $this->faker->randomElement([
                'Comida Rapida',
                'Comida Tipica',
                'Bebidas',
                'Postres',
                'Vegetariano'
            ]),

            'codigo' => strtoupper($this->faker->bothify('CAT###')),

            'estado' => $this->faker->randomElement([
                'Activo',
                'Inactivo'
            ]),
        ];
    }
}
