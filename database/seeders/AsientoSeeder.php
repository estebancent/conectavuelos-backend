<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AsientoSeeder extends Seeder
{
    public function run(): void
    {
        // Traemos los aviones que insertaste en el otro seeder
        // Avion 1: Boeing AR, Avion 2: Embraer AR, Avion 3: Boeing Flybondi, Avion 4: Airbus JetSmart

        $aviones = [
            ['id' => 1, 'tipo' => 'grande'], // Boeing 737
            ['id' => 2, 'tipo' => 'chico'],  // Embraer E190
            ['id' => 3, 'tipo' => 'grande'], // Boeing 737
            ['id' => 4, 'tipo' => 'grande'], // Airbus A320
        ];

        foreach ($aviones as $avion) {

            // Configuración dinámica según el modelo físico del avión
            if ($avion['tipo'] === 'grande') {
                $totalFilas = 20; // Lo hacemos de 20 filas para el entorno académico (120 asientos)
                $letras = ['A', 'B', 'C', 'D', 'E', 'F'];
            } else {
                $totalFilas = 15; // El Embraer es más corto (60 asientos)
                $letras = ['A', 'B', 'C', 'D']; // Sin asientos del medio
            }

            for ($fila = 1; $fila <= $totalFilas; $fila++) {
                foreach ($letras as $letra) {

                    // Definimos Ventana según las letras de cada modelo
                    if ($avion['tipo'] === 'grande') {
                        $esVentana = ($letra === 'A' || $letra === 'F') ? 1 : 0;
                    } else {
                        $esVentana = ($letra === 'A' || $letra === 'D') ? 1 : 0;
                    }

                    // Definimos Clases (Ej: Fila 1 y 2 de Aerolíneas Argentinas tienen Business/Primera)
                    $claseId = 1; // Por defecto Económica
                    if ($avion['id'] == 1 && $fila <= 2) {
                        $claseId = 2; // Business para el Boeing de AR
                    } elseif ($avion['id'] == 2 && $fila == 1) {
                        $claseId = 2; // Business para el Embraer de AR
                    }

                    DB::table('asientos')->insert([
                        'name'       => $fila . $letra,
                        'avion_id'   => $avion['id'],
                        'clase_id'   => $claseId,
                        'fila'       => $fila,
                        'letra'      => $letra,
                        'ventana'    => $esVentana,
                        'is_active'  => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
