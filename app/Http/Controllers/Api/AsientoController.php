<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AsientoService;
use Illuminate\Http\JsonResponse;
use App\Models\Asiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AsientoController extends Controller {

    protected $asientoService;

    public function __construct(AsientoService $asientoService) {
        $this->asientoService = $asientoService;
    }

    /**
     * Endpoint unificado: Cruza el mapa visual del JSON con los IDs y estados reales de pasaje_vuelo
     */
    public function getAsientosPorVuelo(int $vueloId): JsonResponse {
        try {
            // 1. Obtenemos el esquema visual base desde el JSON del Service
            $mapaBase = $this->asientoService->obtenerMapaParaVuelo($vueloId);

            if (empty($mapaBase['filas'])) {
                return response()->json(['error' => 'Mapa de asientos no disponible para este vuelo'], 404);
            }

            // 2. Tomamos el ID de avión real detectado por el Service
            $avionId = $mapaBase['avion_id_real'] ?? 1;

            // 3. Traemos TODOS los asientos físicos de tu BD para este avión
            $asientosBD = Asiento::where('avion_id', $avionId)
                ->get()
                ->keyBy(function ($item) {
                    return strtoupper(trim($item->name));
                });

            // 4. Traemos los asientos ocupados para ESTE vuelo específico
            $asientosOcupadosLocales = DB::table('pasaje_vuelo')
                ->where('vuelo_id', $vueloId)
                ->pluck('asiento_id')
                ->map(fn($id) => (int)$id)
                ->toArray();

            // 5. Recorremos la estructura visual del JSON
            // 5. Recorremos la estructura visual del JSON
foreach ($mapaBase['filas'] as $keyFila => $fila) {
    $numFila = $fila['numero_fila'] ?? ($keyFila + 1);

    foreach ($fila['asientos'] as $keyAsiento => $asientoMock) {

        // 1. Conseguimos Fila y Letra de forma limpia y directa
        $letra = trim($asientoMock['letra'] ?? '');
        $filaJson = trim($asientoMock['fila'] ?? $numFila);

        // 2. FORZAMOS el estándar "1A", "12B", removiendo guiones o espacios que traiga el JSON
        $nombreAsientoKey = strtoupper($filaJson . $letra);

        // Actualizamos el nombre en el mapa final para que Vue reciba "1A" impecable
        $mapaBase['filas'][$keyFila]['asientos'][$keyAsiento]['name'] = $nombreAsientoKey;

        // 3. Cruzamos contra tu Base de Datos local
        if ($asientosBD->has($nombreAsientoKey)) {
            $asientoReal = $asientosBD->get($nombreAsientoKey);
            $idReal = (int)$asientoReal->id;

            // Inyectamos el ID real de la BD (esencial para el :key de Vue)
            $mapaBase['filas'][$keyFila]['asientos'][$keyAsiento]['id'] = $idReal;

            // 4. Verificación de Ocupación Local (Blindada contra tipos de datos)
            // Convertimos todo a enteros idénticos para que in_array funcione sí o sí
            $estaCompradoLocal = in_array($idReal, $asientosOcupadosLocales, false);

            // Regla estricta: si está en pasaje_vuelo, DISPONIBLE ES FALSE. No importa qué diga el JSON de mocks.
            if ($estaCompradoLocal) {
                $mapaBase['filas'][$keyFila]['asientos'][$keyAsiento]['disponible'] = false;
            } else {
                // Si no está comprado localmente, respetamos lo que diga el proveedor externo
                $mapaBase['filas'][$keyFila]['asientos'][$keyAsiento]['disponible'] = (bool)($asientoMock['disponible'] ?? true);
            }

            // Sincronizamos las clases visuales de tu base de datos
            if ((int)$asientoReal->clase_id === 3) {
                $claseString = 'primera';
            } elseif ((int)$asientoReal->clase_id === 2) {
                $claseString = 'business';
            } else {
                $claseString = 'turista';
            }
            $mapaBase['filas'][$keyFila]['asientos'][$keyAsiento]['clase'] = $claseString;

        } else {
            // Resguardo absoluto: si el asiento no existe físicamente en tu BD local, se bloquea por completo
            // Le generamos un ID temporal único para que el :key de Vue no se rompa
            $mapaBase['filas'][$keyFila]['asientos'][$keyAsiento]['id'] = 'error-' . $numFila . '-' . $letra;
            $mapaBase['filas'][$keyFila]['asientos'][$keyAsiento]['disponible'] = false;
            $mapaBase['filas'][$keyFila]['asientos'][$keyAsiento]['clase'] = 'turista';
        }
    }
}

            unset($mapaBase['avion_id_real']);
            $mapaBase['vuelo_id'] = $vueloId;

            return response()->json($mapaBase);

        } catch (\Exception $e) {
            Log::error('Error mapeando asientos en sincronía: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error al procesar el mapa híbrido de asientos',
                'detalle_real' => $e->getMessage()
            ], 500);
        }
    }
}
