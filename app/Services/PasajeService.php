<?php
namespace App\Services;

use App\Models\Pasaje;
use Illuminate\Support\Str;
use Psy\Readline\Hoa\_ProtocolException;
use Illuminate\Support\Facades\DB;
class PasajeService {

    public function emitirPasaje(int $idReserva, int $idPasajero, array $costos): Pasaje {
        $pasaje = Pasaje::create([
            'reserva_id' => $idReserva,
            'persona_id' => $idPasajero,
            'numero_ticket' => 'TCK-' . strtoupper(Str::random(8)),
            'precio_base_vuelo' => $costos['base'],
            'peso_equipaje_extra' => $costos['peso_equipaje'],
            'costo_equipaje_extra' => $costos['costo_equipaje'],
            'precio_asiento_extra' => $costos['precio_asiento'],

            'precio_total_pasaje' => DB::raw(sprintf(
                "calcular_precio_total_pasaje(%f, %f, %f)",
                $costos['base'],
                $costos['costo_equipaje'] ?? 0.00,
                $costos['precio_asiento'] ?? 0.00
            )),

            'fecha_emision' => now()
        ]);

        // ➔ LA CLAVE: Refrescamos desde la base de datos para recuperar el número real
        $pasaje->refresh();

        return $pasaje;
    }
}
