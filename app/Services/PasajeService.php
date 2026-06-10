<?php
namespace App\Services;

use App\Models\Pasaje;
use Illuminate\Support\Str;

class PasajeService {
    public function emitirPasaje(int $idReserva, int $idPasajero, array $costos): Pasaje {
        return Pasaje::create([
            'reserva_id' => $idReserva, // Postgres: reserva_id
            'persona_id' => $idPasajero, // Postgres: persona_id
            'numero_ticket' => 'TCK-' . strtoupper(Str::random(8)),
            'precio_base_vuelo' => $costos['base'],
            'peso_equipaje_extra' => $costos['peso_equipaje'],
            'costo_equipaje_extra' => $costos['costo_equipaje'],
            'precio_asiento_extra' => $costos['precio_asiento'],
            'precio_total_pasaje' => $costos['base'] + $costos['costo_equipaje'] + $costos['precio_asiento'],
            'fecha_emision' => now()
        ]);
    }
}
