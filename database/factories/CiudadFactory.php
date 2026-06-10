<?php

namespace Database\Factories;

use App\Models\Ciudad;
use App\Models\Provincia; // Asegurate de tener este modelo
use Illuminate\Database\Eloquent\Factories\Factory;

class CiudadFactory extends Factory
{
    protected $model = Ciudad::class;

    public function definition(): array
    {
        return [
            'name'         => fake()->city(),
            'provincia_id' => Provincia::factory(), // Crea una provincia automáticamente para el test
        ];
    }
}
