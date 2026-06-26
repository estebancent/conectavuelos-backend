<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;

class PasajeVueloService {

    public function vincularTramoAsiento(int $idPasaje, int $idVuelo, int $idAsiento): void {
        // Ejecutamos la función almacenada pasándole los parámetros de forma segura
        DB::statement('SELECT vincular_tramo_asiento_seguro(?, ?, ?)', [
            $idPasaje,
            $idVuelo,
            $idAsiento
        ]);
    }
}
