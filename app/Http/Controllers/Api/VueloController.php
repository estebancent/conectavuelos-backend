<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aeropuerto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Services\VueloService;

class VueloController extends Controller
{
    public function buscarVuelos(Request $request, VueloService $vueloService)
    {
        // 1. Validación de entrada (Punto 3.1 flujo de CU)
        $data = $request->validate([
            'origen'  => 'required|string',
            'destino' => 'required|string',
            'fecha'   => 'nullable|date'
        ]);

        // 2. Obtención de entidades y verificación de integridad
        $aeropuertoOrigen = Aeropuerto::with('ciudad')->find($data['origen']);
        $aeropuertoDestino = Aeropuerto::with('ciudad')->find($data['destino']);

        // Verificamos que existan los aeropuertos y sus ciudades (Evita error 500 si ciudad es null)
        if (!$aeropuertoOrigen?->ciudad || !$aeropuertoDestino?->ciudad) {
            return response()->json(['error' => 'Aeropuertos o ciudades no operativos'], 404);
        }

        // 3. Acceso a datos externos (Simulación de Capa de Integración)
        $path = storage_path('app/public/data/vuelos.json');

        if (!File::exists($path)) {
            return response()->json(['error' => 'Servicio de datos no disponible'], 503);
        }

        $vuelosExternos = json_decode(File::get($path), true);

        if (!is_array($vuelosExternos)) {
            return response()->json(['error' => 'Formato de datos externos inválido'], 500);
        }

        // 4. Delegación de Lógica de Negocio (Desacoplamiento total del Framework)
        $vuelosFiltrados = $vueloService->filtrarVuelos(
            $vuelosExternos,
            trim($aeropuertoOrigen->ciudad->name),
            trim($aeropuertoDestino->ciudad->name),
            $data['fecha']
        );

        // 5. Salida (Postcondición: Lista de vuelos encontrados)
        return response()->json($vuelosFiltrados);
    }
}
