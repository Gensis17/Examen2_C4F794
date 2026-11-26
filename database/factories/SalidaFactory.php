<?php

namespace Database\Factories;

use App\Models\Guia;
use App\Models\Salida;
use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Salida>
 */
class SalidaFactory extends Factory
{
    protected $model = Salida::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tour_id' => Tour::factory(),
            'guia_id' => Guia::factory(),
            'fecha' => fake()->dateTimeBetween('+1 day', '+2 months')->format('Y-m-d'),
            'cupos_disponibles' => 10,
        ];
    }
}
