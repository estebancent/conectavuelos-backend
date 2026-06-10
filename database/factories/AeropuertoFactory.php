<?php

namespace Database\Factories;

use App\Models\Aeropuerto;
use App\Models\Ciudad;
use Illuminate\Database\Eloquent\Factories\Factory;

class AeropuertoFactory extends Factory
{
    protected $model = Aeropuerto::class;

    public function definition(): array
    {
        return [
            'cod_iata'  => strtoupper(fake()->unique()->lexify('???')), // Genera 3 letras aleatorias (ej: BRC)
            'name'      => fake()->city() . ' International Airport',
            'is_active' => true,
            'ciudad_id' => Ciudad::factory(), // Crea una ciudad automáticamente si no le pasamos una
        ];
    }
}
