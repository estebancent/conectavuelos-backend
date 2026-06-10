<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataGeograficosVuelosSeeder extends Seeder
{
    public function run(): void
    {
        // 1. PAÍS
        DB::table('paises')->insert([
            ['id' => 1, 'name' => 'Argentina'],
        ]);

       // 2. PROVINCIAS
        DB::table('provincias')->insert([
            ['id' => 1, 'name' => 'Buenos Aires', 'pais_id' => 1],
            ['id' => 2, 'name' => 'Corrientes', 'pais_id' => 1],
            ['id' => 3, 'name' => 'Córdoba', 'pais_id' => 1],
            ['id' => 4, 'name' => 'Misiones', 'pais_id' => 1],
            ['id' => 5, 'name' => 'Río Negro', 'pais_id' => 1],
            ['id' => 6, 'name' => 'Mendoza', 'pais_id' => 1],
            ['id' => 7, 'name' => 'Salta', 'pais_id' => 1],
            ['id' => 8, 'name' => 'Jujuy', 'pais_id' => 1],
            ['id' => 9, 'name' => 'Tucumán', 'pais_id' => 1],
            ['id' => 10, 'name' => 'Neuquén', 'pais_id' => 1],
            ['id' => 11, 'name' => 'Chubut', 'pais_id' => 1],
            ['id' => 12, 'name' => 'Tierra del Fuego', 'pais_id' => 1],
            ['id' => 13, 'name' => 'Chaco', 'pais_id' => 1],
        ]);

        // 3. CIUDADES
        DB::table('ciudades')->insert([
            ['id' => 1, 'name' => 'CABA', 'provincia_id' => 1],
            ['id' => 2, 'name' => 'Ezeiza', 'provincia_id' => 1],
            ['id' => 3, 'name' => 'Corrientes', 'provincia_id' => 2],
            ['id' => 4, 'name' => 'Córdoba', 'provincia_id' => 3],
            ['id' => 5, 'name' => 'Puerto Iguazú', 'provincia_id' => 4],
            ['id' => 6, 'name' => 'Bariloche', 'provincia_id' => 5],
            ['id' => 7, 'name' => 'Mendoza', 'provincia_id' => 6],
            ['id' => 8, 'name' => 'Salta', 'provincia_id' => 7],
            ['id' => 9, 'name' => 'San Salvador de Jujuy', 'provincia_id' => 8],
            ['id' => 10, 'name' => 'San Miguel de Tucumán', 'provincia_id' => 9],
            ['id' => 11, 'name' => 'Neuquén', 'provincia_id' => 10],
            ['id' => 12, 'name' => 'Puerto Madryn', 'provincia_id' => 11],
            ['id' => 13, 'name' => 'Ushuaia', 'provincia_id' => 12],
            ['id' => 14, 'name' => 'Resistencia', 'provincia_id' => 13],
        ]);

        // 4. AEROPUERTOS (Datos legales IATA )
        DB::table('aeropuertos')->insert([
            ['cod_iata' => 'AEP', 'name' => 'Aeroparque Jorge Newbery', 'ciudad_id' => 1],
            ['cod_iata' => 'EZE', 'name' => 'Aeropuerto Internacional Ezeiza', 'ciudad_id' => 2],
            ['cod_iata' => 'CNQ', 'name' => 'Aeropuerto Dr. Fernando Piragine Niveyro', 'ciudad_id' => 3],
            ['cod_iata' => 'COR', 'name' => 'Aeropuerto Ing. Ambrosio Taravella', 'ciudad_id' => 4],
            ['cod_iata' => 'IGR', 'name' => 'Aeropuerto Int. Mayor Carlos Krause', 'ciudad_id' => 5],
            ['cod_iata' => 'BRC', 'name' => 'Aeropuerto Teniente Luis Candelaria', 'ciudad_id' => 6],
            ['cod_iata' => 'MDZ', 'name' => 'Aeropuerto Gob. Francisco Gabrielli', 'ciudad_id' => 7],
            ['cod_iata' => 'SLA', 'name' => 'Aeropuerto Int. Martín Miguel de Güemes', 'ciudad_id' => 8],
            ['cod_iata' => 'JUJ', 'name' => 'Aeropuerto Int. Gobernador Horacio Guzmán', 'ciudad_id' => 9],
            ['cod_iata' => 'TUC', 'name' => 'Aeropuerto Int. Teniente Benjamín Matienzo', 'ciudad_id' => 10],
            ['cod_iata' => 'NQN', 'name' => 'Aeropuerto Int. Presidente Perón', 'ciudad_id' => 11],
            ['cod_iata' => 'PMY', 'name' => 'Aeropuerto El Tehuelche', 'ciudad_id' => 12],
            ['cod_iata' => 'USH', 'name' => 'Aeropuerto Int. Malvinas Argentinas', 'ciudad_id' => 13],
            ['cod_iata' => 'RES', 'name' => 'Aeropuerto Int. Resistencia', 'ciudad_id' => 14],
        ]);

        // 5. AEROLÍNEAS
        DB::table('aerolineas')->insert([
            ['id' => 1, 'name' => 'Aerolíneas Argentinas'],
            ['id' => 2, 'name' => 'FlyBondi'],
            ['id' => 3, 'name' => 'JetSmart'],
        ]);

        // 6. CLASES (Para que el seeder de asientos no falle)
        DB::table('clases')->insert([
            ['id' => 1, 'name' => 'Económica'],
            ['id' => 2, 'name' => 'Business'],
            ['id' => 3, 'name' => 'PrimeraClase'],
        ]);
        // 7. AVIONES (relacionados con aerolíneas, para que el seeder de vuelos no falle)
        DB::table('aviones')->insert([
            // Aviones de Aerolíneas Argentinas (Id: 1)
            ['id' => 1, 'modelo' => 'Boeing 737-800', 'aerolinea_id' => 1],
            ['id' => 2, 'modelo' => 'Embraer E190', 'aerolinea_id' => 1],

            // Aviones de FlyBondi (Id: 2)
            ['id' => 3, 'modelo' => 'Boeing 737-800', 'aerolinea_id' => 2],

            // Aviones de JetSmart (Id: 3)
            ['id' => 4, 'modelo' => 'Airbus A320-200', 'aerolinea_id' => 3],
        ]);
    }
}
