<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        //  Buscar el rol admin

         $adminRole = Role::where('name', 'client')->first();

        //  Crear admin
        User::firstOrCreate(
            ['email' => 'ing2_vuelos@unne.com'], // evita duplicados
            [
                'name' => 'Esteban Centurion',
                'password' => 'cliente123', //  se hashea solo
                'phone' => '123456789',
                'dni' => '12345678',
                'address' => 'Sin dirección',
                'role_id' => $adminRole->id,
                'is_active' => true,
            ]
        );
    }
}
