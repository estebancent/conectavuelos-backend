<?php

namespace Database\Factories;

use App\Models\Provincia;
use App\Models\Pais; // Asegurate de tener el modelo Pais importado
use Illuminate\Database\Eloquent\Factories\Factory;

class ProvinciaFactory extends Factory
{
    protected $model = Provincia::class;

    public function definition(): array
    {
        return [
            'name'    => fake()->state(),
            'pais_id' => Pais::factory(), // Crea el país automáticamente de fondo
        ];
    }
}
