<?php

namespace App\Services;

use App\Models\Reserva;

class ReservaService {

    /**
     * Crea la cabecera de la reserva vinculada al comprador autenticado
     * @param int $idComprador
     * @return Reserva
     */
    public function crearCabecera(int $idComprador): Reserva {
        return Reserva::create([
            'persona_id'    => $idComprador,  // ◄--- CORREGIDO: Según pgAdmin es persona_id
            'fecha_reserva' => now(),         // Coincide con tu columna timestamp
            'estado'        => 'pendiente'    // Coincide con tu columna character varying
        ]);
    }

    /**
     * Cambia el estado de la reserva a confirmada una vez aprobado el pago
     * @param Reserva $reserva
     * @return void
     */
    public function confirmarReserva(Reserva $reserva): void {
        $reserva->update([
            'estado' => 'confirmada' // Cambia el estado en la base de datos
        ]);
    }
}
