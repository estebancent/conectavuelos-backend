<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         $this->call([
            DataGeograficosVuelosSeeder::class, // 1. Base geográfica, aerolíneas y aviones
            AsientoSeeder::class,               // 2. Asientos (requiere aviones y clases)
            //VueloSeeder::class,                 // 3. Vuelos (requiere aeropuertos y aviones)
            MetodoPagoSeeder::class,            // 4. Métodos de pago libres
            RoleSeeder::class,                  // 5. Roles de usuario
            UserSeeder::class,                  // 6. Usuarios y personas de prueba
        ]);

      //  User::factory()->create([
        //    'name' => 'Test User',
        //    'email' => 'test@example.com',
        //]);

    }
}
