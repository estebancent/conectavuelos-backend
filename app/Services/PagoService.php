<?php

namespace App\Services;

use App\Models\Pago;
use Illuminate\Support\Carbon;

class PagoService {

    /**
     * Registra el pago simulado de la reserva en la base de datos.
     */
    public function procesarPagoTransaccion($reservaId, $metodoPagoId, $montoTotal) {

        // 🛑 FORZAMOS el mapeo correcto con los nombres exactos de tus columnas en Postgres
        return Pago::create([
            'reserva_id'     => $reservaId,      // Clave foránea a reservas
            'metodo_pago_id' => $metodoPagoId,   // Clave foránea a metodos_pago
            'monto'          => $montoTotal,
            'estado_pago'    => 'aprobado',      // Simulación automática aprobada
            'fecha_pago'     => Carbon::now()
        ]);
    }
}
