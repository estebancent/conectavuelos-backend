<?php

namespace App\Services;

use Carbon\Carbon;

class VueloService
{
    /**
     * Responsabilidad: Aplicar criterios de filtrado sobre una colección de vuelos.
     * Esta lógica es independiente de Laravel.
     */
    public function filtrarVuelos(array $vuelos, string $origen, string $destino, ?string $fecha)
    {
        return collect($vuelos)->filter(function ($vuelo) use ($origen, $destino, $fecha) {

            // 1. Validar coincidencia de ruta (Normalización de strings)
            $matchRuta = trim($vuelo['origen'] ?? '') === $origen &&
                         trim($vuelo['destino'] ?? '') === $destino;

            if (!$matchRuta) {
                return false;
            }

            // 2. Validar coincidencia de fecha si el usuario la proporcionó
            if ($fecha) {
                try {
                    // Usamos Carbon para normalizar formatos de fecha distintos
                    $fechaVuelo = Carbon::parse($vuelo['salida'])->format('Y-m-d');
                    if ($fechaVuelo !== $fecha) {
                        return false;
                    }
                } catch (\Exception $e) {
                    // Si la fecha del JSON es inválida, descartamos este vuelo en particular
                    return false;
                }
            }

            return true;
        })->values(); // Reindexar el array para el JSON final
    }
}
