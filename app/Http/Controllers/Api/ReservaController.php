<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\PersonaService;
use App\Services\ReservaService;
use App\Services\PasajeService;
use App\Services\PasajeVueloService;
use App\Services\PagoService;
use App\Models\Vuelo;
use App\Models\Persona; // ◄--- IMPORTANTE: Importamos el modelo Persona
use App\Http\Controllers\Controller;

class ReservaController extends Controller {

    protected $personaService, $reservaService, $pasajeService, $pasajeVueloService, $pagoService;

    public function __construct(
        PersonaService $perSrv, ReservaService $resSrv,
        PasajeService $pasSrv, PasajeVueloService $pvSrv, PagoService $pagSrv
    ) {
        $this->personaService = $perSrv;
        $this->reservaService = $resSrv;
        $this->pasajeService = $pasSrv;
        $this->pasajeVueloService = $pvSrv;
        $this->pagoService = $pagSrv;
    }

    /**
     * Procesa la reserva de un vuelo consumido desde la API externa (mock)
     */
public function reservarVuelo(Request $request) {

        // 1. Validación de entrada
        $request->validate([
            'vuelo_id' => 'required',
            'vuelo_datos' => 'required|array',
            'vuelo_datos.origen' => 'required|string',
            'vuelo_datos.destino' => 'required|string',
            'vuelo_datos.precio' => 'required|numeric',
            'vuelo_datos.avion_id' => 'required|integer',
            'vuelo_datos.fecha_salida' => 'required',
            'vuelo_datos.fecha_llegada' => 'required',
            'vuelo_datos.distancia_km' => 'required|integer',
            'metodo_pago_id' => 'required|exists:metodos_pago,id', // Validado contra tu tabla metodos_pago
            'pasajeros' => 'required|array|min:1',
            'pasajeros.*.datos.nro_documento' => 'required|integer',
            'pasajeros.*.datos.nombre' => 'required|string',
            'pasajeros.*.datos.apellido' => 'required|string',
            'pasajeros.*.datos.email' => 'required|email',
            'pasajeros.*.id_asiento' => 'required|exists:asientos,id'
        ]);

        DB::beginTransaction();
        try {

            //se DETECTA SI EL COMPRADOR ESTÁ LOGUEADO
            $usuarioLogueado = auth('sanctum')->user();
            $idPersonaComprador = null;

            if ($usuarioLogueado && !empty($usuarioLogueado->persona_id)) {
                // Si el usuario está logueado y tiene persona vinculada
                $idPersonaComprador = $usuarioLogueado->persona_id;
            } else {
                // Caso Invitado: Registramos/Buscamos a la primera persona del formulario
                $primerPasajeroData = $request->pasajeros[0]['datos'];
                $titularInvitado = $this->personaService->obtenerORegistrar($primerPasajeroData);
                $idPersonaComprador = $titularInvitado->id; // Columna 'id' de la tabla personas
            }

            // 2. Registrar u obtener el Vuelo localmente (usando nombres de columnas reales)
         // 2. Registrar u obtener el Vuelo localmente (incluyendo codigo_vuelo)
            $vuelo = Vuelo::firstOrCreate(
                [
                    'codigo_vuelo' => $request->vuelo_datos['codigo_vuelo'] ?? 'COMP-ERR', // Evita nulos si el front no lo envía
                    'origen' => substr($request->vuelo_datos['origen'], 0, 3),
                    'destino' => substr($request->vuelo_datos['destino'], 0, 3),
                    'fecha_salida' => $request->vuelo_datos['fecha_salida']
                ],
                [
                    'fecha_llegada' => $request->vuelo_datos['fecha_llegada'],
                    'distancia_km'  => $request->vuelo_datos['distancia_km'],
                    'precio'        => $request->vuelo_datos['precio'],
                    'avion_id'      => $request->vuelo_datos['avion_id'] ?? 1,
                    'is_active'     => true
                ]
            );

            // 3. Crear la Cabecera de la Reserva local (Pasamos el id de la persona)
            $reserva = $this->reservaService->crearCabecera($idPersonaComprador);

            if (!$reserva || is_null($reserva->id)) {
                throw new \Exception("No se pudo persistir la cabecera de la Reserva. Revisá el fillable de Reserva.");
            }

            $montoTotalInversion = 0;

            // 4. Procesar Pasajeros y emitir Pasajes individuales
            foreach ($request->pasajeros as $item) {
                // Obtenemos o registramos al pasajero usando tu PersonaService
                $pasajeroReal = $this->personaService->obtenerORegistrar($item['datos']);

                if (!$pasajeroReal || is_null($pasajeroReal->id)) {
                    throw new \Exception("Falló el registro del pasajero con DNI: " . $item['datos']['nro_documento']);
                }

                $costosTicket = [
                    'base' => $vuelo->precio,
                    'peso_equipaje' => $item['peso_equipaje_extra'] ?? 0.00,
                    'costo_equipaje' => $item['costo_equipaje_extra'] ?? 0.00,
                    'precio_asiento' => $item['precio_asiento_extra'] ?? 0.00,
                ];

                // Emitir Pasaje vinculando las claves correctas ('id' de reserva e 'id' de persona pasajera)
                $pasaje = $this->pasajeService->emitirPasaje($reserva->id, $pasajeroReal->id, $costosTicket);

                if (!$pasaje || is_null($pasaje->id)) {
                    throw new \Exception("No se pudo emitir el modelo Pasaje.");
                }

                $montoTotalInversion += $pasaje->precio_total_pasaje;

                // Vincular tramo en la intermedia 'pasaje_vuelo' con nombres estándar de columna
                $this->pasajeVueloService->vincularTramoAsiento($pasaje->id, $vuelo->id, $item['id_asiento']);
            }

            // 5. Procesar el Pago correspondiente
            $pago = $this->pagoService->procesarPagoTransaccion($reserva->id, $request->metodo_pago_id, $montoTotalInversion);

            if ($pago && $pago->estado_pago === 'aprobado') {
                $this->reservaService->confirmarReserva($reserva);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => '¡Reserva procesada con éxito!',
                'id_reserva' => $reserva->id,
                'vuelo_id_local' => $vuelo->id,
                'monto_total' => $montoTotalInversion
            ], 201);

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();

            // Código 23505 = Registro Duplicado / Unique Violation en PostgreSQL
            if ($e->getCode() === '23505' || str_contains($e->getMessage(), 'pasaje_vuelo_vuelo_id_asiento_id_unique')) {
                return response()->json([
                    'success' => false,
                    'message' => '¡Uno de los asientos elegidos ya fue reservado por otro pasajero hace instantes! Por favor, selecciona otro asiento.',
                    'error_real_bd' => 'Asiento no disponible, seleccione otro asiento.'
                ], 422); // Enviamos código 422 (Entidad no procesable) que es el correcto para negocio
            }

            return response()->json([
                'success' => false,
                'message' => 'Error de base de datos al procesar la reserva.',
                'error_real_bd' => $e->getMessage()
            ], 500);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error general al procesar la reserva.',
                'error_real_bd' => $e->getMessage(),
                'linea' => $e->getLine()
            ], 500);
        }
    }
}
