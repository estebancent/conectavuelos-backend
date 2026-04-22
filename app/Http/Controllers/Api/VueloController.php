<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aeropuerto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
class VueloController extends Controller
{
    public function buscarVuelos(Request $request)
{
    // Responsabilidad: Recibir datos de búsqueda
    $origenIata = $request->query('origen');
    $destinoIata = $request->query('destino');
    $fecha = $request->query('fecha');

    // Precondición: El usuario ingresó datos (validación básica)
    if (!$origenIata || !$destinoIata) {
        return response()->json(['error' => 'Datos de búsqueda inválidos'], 400); // Excepción
    }

    $aeropuertoOrigen = Aeropuerto::with('ciudad')->find($origenIata);
    $aeropuertoDestino = Aeropuerto::with('ciudad')->find($destinoIata);

    if (!$aeropuertoOrigen || !$aeropuertoDestino) {
        return response()->json(['error' => 'Aeropuertos no operativos'], 404);
    }

    $nombreCiudadOrigen = trim($aeropuertoOrigen->ciudad->name);
    $nombreCiudadDestino = trim($aeropuertoDestino->ciudad->name);

    // Referencia: Capa de Integración (Mock JSON)
    $path = storage_path('app/public/data/vuelos.json');

    if (!File::exists($path)) {
        // Excepción: Error en la consulta a servicios externos
        return response()->json(['error' => 'Servicio externo no disponible'], 503);
    }

    $vuelosExternos = json_decode(File::get($path), true);

    // Responsabilidad: Aplicar criterios de filtrado (Origen, Destino y Fecha)
    $vuelosFiltrados = collect($vuelosExternos)->filter(function ($vuelo) use ($nombreCiudadOrigen, $nombreCiudadDestino, $fecha) {

    // 1. Validar Ruta
    $matchRuta = trim($vuelo['origen']) === $nombreCiudadOrigen &&
                 trim($vuelo['destino']) === $nombreCiudadDestino;

    // 2. Validar Fecha (Comparación estricta de Y-m-d)
    $matchFecha = true;
    if ($fecha) {
        try {
            // Convertimos la fecha del JSON a formato YYYY-MM-DD para comparar
            $fechaVuelo = Carbon::parse($vuelo['salida'])->format('Y-m-d');

            // Comparamos contra la fecha que viene del input de Vue
            $matchFecha = ($fechaVuelo === $fecha);
        } catch (\Exception $e) {
            $matchFecha = false; // Si el formato del JSON está mal, no lo muestra
        }
    }

    return $matchRuta && $matchFecha;
});

    // Salida: Lista de vuelos o mensaje vacío (cumple Postcondición)
    return response()->json($vuelosFiltrados->values());
}
}
