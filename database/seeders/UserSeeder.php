<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Persona;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Obtener los roles existentes desde la base de datos
        $adminRole = Role::where('name', 'admin')->first();
        $clientRole = Role::where('name', 'client')->first();

        // 2. CREAR O BUSCAR LA PERSONA (Evita duplicar usando el email o DNI)
        $personaAdmin = Persona::firstOrCreate(
            ['email' => 'ing2_vuelos@unne.com'], // Condición de unicidad
            [
                'tipo_documento' => 'DNI',
                'nro_documento' => 12345678,
                'nombre' => 'Esteban',
                'apellido' => 'Centurión',
                'telefono' => '123456789',
                'fechanac' => '2000-01-01', // Formato YYYY-MM-DD
            ]
        );

        // 3. CREAR EL USUARIO ASOCIADO (Admin)
        // Usamos la relación o buscamos por el 'name' (nombre_usuario) para no duplicar
        User::firstOrCreate(
            ['name' => 'EstebanCenturion'], // Tu nombre de usuario único
            [
                'password' => 'cliente123', // El mutador cast 'hashed' se encarga de encriptarla
                'persona_id' => $personaAdmin->id,
                'role_id' => $adminRole->id,
                'is_active' => true,
            ]
        );

        // --- EJEMPLO PARA CREAR UN CLIENTE EXTRA ---
        $personaCliente = Persona::firstOrCreate(
            ['email' => 'agustin.ojeda@gmail.com'],
            [
                'tipo_documento' => 'DNI',
                'nro_documento' => 39876108,
                'nombre' => 'Agustin',
                'apellido' => 'Ojeda',
                'telefono' => '987654321',
                'fechanac' => '1995-05-15',
            ]
        );

        User::firstOrCreate(
            ['name' => 'agustinojeda95'],
            [
                'password' => 'user123',
                'persona_id' => $personaCliente->id,
                'role_id' => $clientRole->id,
                'is_active' => true,
            ]
        );
    }
}
