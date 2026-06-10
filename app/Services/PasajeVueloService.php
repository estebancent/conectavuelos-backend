<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;

class PasajeVueloService {
    public function vincularTramoAsiento(int $idPasaje, int $idVuelo, int $idAsiento): void {
       DB::table('pasaje_vuelo')->insert([
            'pasaje_id' => $idPasaje, // Antes decía id_pasaje
            'vuelo_id' => $idVuelo,   // Antes decía id_vuelo
            'asiento_id' => $idAsiento, // Antes decía id_asiento
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
