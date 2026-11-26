<?php

namespace Database\Factories;

use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tour>
 */
class TourFactory extends Factory
{
    protected $model = Tour::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement(['Canopy', 'Aguas termales', 'Cabalgata', 'Caminata al cráter', 'Tubing']),
            'precio_por_persona' => fake()->numberBetween(10, 60) * 1000,
            'duracion_horas' => fake()->numberBetween(1, 8),
        ];
    }
}
