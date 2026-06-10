<?php

namespace App\Services;

use App\Models\Persona;
use Illuminate\Support\Carbon;

class PersonaService {

    /**
     * Busca una persona por DNI o la registra si no existe.
     * @param array $datos
     * @return Persona|null
     */
    public function obtenerORegistrar(array $datos) {
        // 1. Limpieza preventiva de la fecha de nacimiento para PostgreSQL
        $fechaNacimiento = null;
        if (!empty($datos['fechanac'])) {
            try {
                // Parseamos la fecha que venga de Vue y la dejamos en estricto formato YYYY-MM-DD
                $fechaNacimiento = Carbon::parse($datos['fechanac'])->format('Y-m-d');
            } catch (\Exception $e) {
                $fechaNacimiento = null; // Si tiene un formato inválido, mandamos null
            }
        }

        // 2. Ejecutamos la inserción o búsqueda segura
        return Persona::firstOrCreate(
            ['nro_documento' => $datos['nro_documento']], // Criterio único de búsqueda
            [
                'tipo_documento' => $datos['tipo_documento'] ?? 'DNI',
                'nombre'         => $datos['nombre'],
                'apellido'       => $datos['apellido'],
                'email'          => $datos['email'],
                'telefono'       => !empty($datos['telefono']) ? $datos['telefono'] : null,
                'fechanac'       => $fechaNacimiento // Guardado seguro en Postgres
            ]
        );
    }
}
