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
        // 1. Validación de entrada
        $data = $request->validate([
            'origen'       => 'required|string', // Viene el ID o Código IATA
            'destino'      => 'required|string',
            'fecha_salida' => 'nullable|date' // Cambiado a fecha_salida para ser consistente
        ]);

        // 2. Obtención de entidades y verificación de integridad
        $aeropuertoOrigen = Aeropuerto::with('ciudad')->find($data['origen']);
        $aeropuertoDestino = Aeropuerto::with('ciudad')->find($data['destino']);

        // Verificamos que existan los aeropuertos en la Base de Datos
        if (!$aeropuertoOrigen || !$aeropuertoDestino) {
            return response()->json(['error' => 'Aeropuertos no operativos en el sistema local'], 404);
        }

        // 3. Acceso a datos externos (Mock JSON)
        $path = storage_path('app/public/data/vuelos.json');

        if (!File::exists($path)) {
            return response()->json(['error' => 'Servicio de datos no disponible'], 503);
        }

        $vuelosExternos = json_decode(File::get($path), true);

        if (!is_array($vuelosExternos)) {
            return response()->json(['error' => 'Formato de datos externos inválido'], 500);
        }

        // 4. Delegación de Lógica de Negocio
        // ➔ PASAMOS EL COD_IATA DIRECTAMENTE PARA EL MATCH CON EL JSON NUEVO
        // ➔ CORREGIMOS EL INPUT DE LA FECHA A $data['fecha_salida']
        $vuelosFiltrados = $vueloService->filtrarVuelos(
            $vuelosExternos,
            trim($aeropuertoOrigen->cod_iata),
            trim($aeropuertoDestino->cod_iata),
            $data['fecha_salida'] ?? null
        );

        // 5. Salida
        return response()->json($vuelosFiltrados);
    }
}
