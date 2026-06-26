<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\ReservaVueloFacade; // ◄--- Inyectamos únicamente la fachada

class ReservaController extends Controller {

    protected $reservaFacade;

    // El controlador ahora solo conoce a la Fachada
    public function __construct(ReservaVueloFacade $reservaFacade) {
        $this->reservaFacade = $reservaFacade;
    }

    /**
     * Procesa la reserva delegando la lógica de negocio a la Fachada
     */
    public function reservarVuelo(Request $request) {

        // 1. Validación de entrada (con tu regla de codigo_vuelo agregada)
        $datosValidados = $request->validate([
            'vuelo_id' => 'required',
            'vuelo_datos' => 'required|array',
            'vuelo_datos.codigo_vuelo' => 'required|string',
            'vuelo_datos.origen' => 'required|string',
            'vuelo_datos.destino' => 'required|string',
            'vuelo_datos.precio' => 'required|numeric',
            'vuelo_datos.avion_id' => 'required|integer',
            'vuelo_datos.fecha_salida' => 'required',
            'vuelo_datos.fecha_llegada' => 'required',
            'vuelo_datos.distancia_km' => 'required|integer',
            'metodo_pago_id' => 'required|exists:metodos_pago,id',
            'pasajeros' => 'required|array|min:1',
            'pasajeros.*.datos.nro_documento' => 'required|integer',
            'pasajeros.*.datos.nombre' => 'required|string',
            'pasajeros.*.datos.apellido' => 'required|string',
            'pasajeros.*.datos.email' => 'required|email',
            'pasajeros.*.id_asiento' => 'required|exists:asientos,id',

            // ➔ REVISÁ QUE ESTAS TRES LÍNEAS ESTÉN SÍ O SÍ ACÁ:
    'pasajeros.*.peso_equipaje_extra' => 'nullable|numeric',
    'pasajeros.*.costo_equipaje_extra' => 'nullable|numeric',
    'pasajeros.*.precio_asiento_extra' => 'nullable|numeric',
        ]);

        try {
            // Capturamos el usuario si está autenticado
            $usuarioLogueado = auth('sanctum')->user();

            // 2. DELEGACIÓN: La Fachada se encarga de todo el ecosistema de servicios
            $resultado = $this->reservaFacade->procesarReservaCompleta($datosValidados, $usuarioLogueado);

            return response()->json([
                'success' => true,
                'message' => '¡Reserva procesada con éxito!',
                'id_reserva' => $resultado['id_reserva'],
                'vuelo_id_local' => $resultado['vuelo_id_local'],
                'monto_total' => $resultado['monto_total']
            ], 201);

        } catch (\Illuminate\Database\QueryException $e) {
            // Mantenemos tu captura blindada del error de Postgres 23505 para el Front
            if ($e->getCode() === '23505' || str_contains($e->getMessage(), 'pasaje_vuelo_vuelo_id_asiento_id_unique')) {
                return response()->json([
                    'success' => false,
                    'message' => '¡Uno de los asientos elegidos ya fue reservado por otro pasajero hace instantes! Por favor, selecciona otro asiento.',
                    'error_real_bd' => 'Asiento no disponible, seleccione otro asiento.'
                ], 422);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error de base de datos al procesar la reserva.',
                'error_real_bd' => $e->getMessage()
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error general al procesar la reserva.',
                'error_real_bd' => $e->getMessage(),
                'linea' => $e->getLine()
            ], 500);
        }
    }
}
