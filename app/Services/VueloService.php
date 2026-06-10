<?php

namespace App\Services;

use Carbon\Carbon;

class VueloService
{
    /**
     * Aplica criterios de filtrado comparando los Códigos IATA y las fechas del Mock.
     */
    public function filtrarVuelos(array $vuelos, string $origenIata, string $destinoIata, ?string $fecha)
    {
        return collect($vuelos)->filter(function ($vuelo) use ($origenIata, $destinoIata, $fecha) {

            // 1. Validar coincidencia por CÓDIGO IATA (CNQ, AEP, etc.) en mayúsculas
            $matchRuta = strtoupper(trim($vuelo['origen'] ?? '')) === strtoupper($origenIata) &&
                         strtoupper(trim($vuelo['destino'] ?? '')) === strtoupper($destinoIata);

            if (!$matchRuta) {
                return false;
            }

            // 2. Validar coincidencia de fecha si viene desde el Front
            if ($fecha) {
                try {
                    // Normalizamos la fecha del JSON (2026-06-15 08:30:00 -> 2026-06-15)
                    $fechaVuelo = Carbon::parse($vuelo['fecha_salida'])->format('Y-m-d');
                    // Normalizamos la fecha que viene del Request por si tiene otro formato
                    $fechaBusqueda = Carbon::parse($fecha)->format('Y-m-d');

                    if ($fechaVuelo !== $fechaBusqueda) {
                        return false;
                    }
                } catch (\Exception $e) {
                    return false;
                }
            }

            return true;
        })->values();
    }
}
