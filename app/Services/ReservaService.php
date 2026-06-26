<?php

namespace App\Services;

use App\Models\Reserva;

use Illuminate\Support\Facades\DB;

class ReservaService {

    public function crearCabecera(int $idComprador): Reserva {
        return Reserva::create([
            'persona_id'    => $idComprador,
            'fecha_reserva' => now(),
            'estado'        => 'pendiente'
        ]);
    }

    public function confirmarReserva(Reserva $reserva): void {
        // ➔ INVOCAMOS EL PROCEDIMIENTO ALMACENADO CON CALL
        DB::statement('CALL confirmar_reserva_proc(?)', [
            $reserva->id
        ]);

        // ➔ REFRESCAMOS EL MODELO: Sincroniza el estado en la memoria de Laravel
        $reserva->refresh();
    }
}
