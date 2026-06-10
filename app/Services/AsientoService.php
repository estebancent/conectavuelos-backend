<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AsientoService {

    /**
     * Obtiene el mapa del JSON haciendo un match basado en el mock de vuelos externos
     */
    public function obtenerMapaParaVuelo(int $vueloId): array
    {
        // 1. LEER EL MOCK DE VUELOS (Simulando la API externa)
        $pathVuelos = storage_path('app/public/data/vuelos.json');
        $modeloAvionDelVuelo = 'Boeing 737'; // Fallback por las dudas

        if (file_exists($pathVuelos)) {
            $vuelosRaw = file_get_contents($pathVuelos);
            $vuelosLista = json_decode($vuelosRaw, true);

            // Buscamos el vuelo que seleccionó el usuario en el Front
            $vueloEncontrado = collect($vuelosLista)->firstWhere('id', $vueloId);

            if ($vueloEncontrado) {
                // Si tu mock externo trae directamente el string del modelo
                if (isset($vueloEncontrado['modelo_avion'])) {
                    $modeloAvionDelVuelo = $vueloEncontrado['modelo_avion'];
                }
                // Si el mock trae un 'avion_id' numérico, le pegamos a tu base de datos real
                elseif (isset($vueloEncontrado['avion_id'])) {
                    $avionBD = DB::table('aviones')->where('id', $vueloEncontrado['avion_id'])->first();
                    if ($avionBD) {
                        $modeloAvionDelVuelo = $avionBD->modelo; // Ejemplo: "Boeing 737-800"
                    }
                }
            }
        }

        // 2. LEER EL ARCHIVO JSON DE CONFIGURACIONES DE ASIENTOS
        $pathAsientos = storage_path('app/public/data/asientos.json');

        if (!file_exists($pathAsientos)) {
            return ['configuracion' => '3-3', 'filas' => []];
        }

        $jsonAsientosRaw = file_get_contents($pathAsientos);
        $modelosDisponibles = json_decode($jsonAsientosRaw, true);

        if (!$modelosDisponibles) {
            return ['configuracion' => '3-3', 'filas' => []];
        }

        // 3. BUSCAR EL MAPA DEL MODELO EN EL JSON (Match inteligente)
        $mapaSeleccionado = null;

        foreach ($modelosDisponibles as $modeloNombreJson => $estructura) {
            if (Str::contains(strtolower($modeloAvionDelVuelo), strtolower($modeloNombreJson))) {
                $mapaSeleccionado = $estructura;
                break;
            }
        }

        // Fallback seguro si no hay coincidencia
        if (!$mapaSeleccionado) {
            $mapaSeleccionado = $modelosDisponibles['Boeing 737'] ?? ['configuracion' => '3-3', 'filas' => []];
        }

        // 4. NORMALIZACIÓN DE DATOS PARA EL CONTROLADOR Y FRONT-END
        // Guardamos el avion_id detectado para saber a qué avión dispararle en la BD
        $mapaSeleccionado['avion_id_real'] = $vueloEncontrado['avion_id'] ?? 1;

        foreach ($mapaSeleccionado['filas'] as $keyFila => $fila) {
            // Conseguimos el número de fila por si no está seteado individualmente en el asiento
            $numFila = $fila['numero_fila'] ?? ($keyFila + 1);

            foreach ($fila['asientos'] as $keyAsiento => $asiento) {
                // Normalizamos el ID del mock si hiciera falta
                if (isset($asiento['id_asiento']) && !isset($asiento['id'])) {
                    $mapaSeleccionado['filas'][$keyFila]['asientos'][$keyAsiento]['id'] = $asiento['id_asiento'];
                }

                // 🔥 REFUERZO CRÍTICO: Aseguramos que la propiedad 'name' exista siempre en el array modificado
                // Si combinamos la fila del JSON con su letra, nos aseguramos de que dé por ejemplo "1A" de forma consistente
                if (!isset($asiento['name'])) {
                    $filaAsiento = $asiento['fila'] ?? $numFila;
                    $letraAsiento = $asiento['letra'] ?? '';
                    $mapaSeleccionado['filas'][$keyFila]['asientos'][$keyAsiento]['name'] = strtoupper(trim($filaAsiento . $letraAsiento));
                } else {
                    // Si ya existía, lo forzamos a mayúsculas limpias por las dudas
                    $mapaSeleccionado['filas'][$keyFila]['asientos'][$keyAsiento]['name'] = strtoupper(trim($asiento['name']));
                }
            }
        }

        return $mapaSeleccionado;
    }

    /**
 * Ocupa un asiento directamente en el archivo JSON del proveedor externo
 */
public function ocuparAsientoEnMock(int $vueloId, string $nombreAsiento): bool
{
    // 1. Averiguar el modelo de avión usando el vueloId
    $pathVuelos = storage_path('app/public/data/vuelos.json');
    $modeloAvion = null;

    if (file_exists($pathVuelos)) {
        $vuelos = json_decode(file_get_contents($pathVuelos), true);
        $vuelo = collect($vuelos)->firstWhere('id', $vueloId);
        if ($vuelo) {
            $modeloAvion = $vuelo['modelo_avion'] ?? null;
        }
    }

    // Si no encontramos el vuelo, no podemos saber qué avión modificar
    if (!$modeloAvion) {
        return false;
    }

    // 2. Leer el JSON de asientos y buscar el match del avión
    $pathAsientos = storage_path('app/public/data/asientos.json');
    if (!file_exists($pathAsientos)) {
        return false;
    }

    $modelosDisponibles = json_decode(file_get_contents($pathAsientos), true);
    $seEncontroYModifico = false;

    foreach ($modelosDisponibles as $modeloNombreJson => &$estructura) {
        // Match inteligente por nombre de avión
        if (Str::contains(strtolower($modeloAvion), strtolower($modeloNombreJson))) {

            // Recorremos las filas y asientos buscando el 'name' (ej: "1C")
            foreach ($estructura['filas'] as &$fila) {
                foreach ($fila['asientos'] as &$asiento) {
                    if (strtoupper(trim($asiento['name'])) === strtoupper(trim($nombreAsiento))) {

                        // 🔥 Pasamos el asiento a NO disponible en el mock externo
                        $asiento['disponible'] = false;
                        $seEncontroYModifico = true;
                        break 2; // Salimos de ambos bucles
                    }
                }
            }
        }
    }

    // 3. Si se modificó el estado, guardamos los cambios de vuelta en el archivo físico
    if ($seEncontroYModifico) {
        file_put_contents(
            $pathAsientos,
            json_encode($modelosDisponibles, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
        return true;
    }

    return false;
}
}
