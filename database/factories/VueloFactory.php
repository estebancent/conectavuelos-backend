<?php

namespace Database\Factories;

use App\Models\Vuelo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vuelo>
 */
class VueloFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
        public function definition(): array
        {
           return [
            'codigo_vuelo' => 'FO-' . fake()->unique()->randomNumber(4), // Genera algo como "FO-4821"
            'origen' => 'CNQ',
            'destino' => 'AEP',
            'fecha_salida' => '2026-07-15 08:00:00',
            'fecha_llegada' => '2026-07-15 10:00:00',
            'distancia_km' => 1000,
            'precio' => 150.00,
            'avion_id' => 1,
            'is_active' => true
        ];
        }

}
