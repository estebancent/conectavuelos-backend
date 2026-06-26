<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\Vuelo;
use App\Services\PersonaService;
use App\Services\ReservaService;
use App\Services\PasajeService;
use App\Services\PasajeVueloService;
use App\Services\PagoService;

class ReservaVueloFacade {

    protected $personaService, $reservaService, $pasajeService, $pasajeVueloService, $pagoService;

    // El constructor recibe el subsistema completo por Inyección de Dependencias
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
     * Orquesta todo el flujo complejo de la reserva en una transacción aislada
     */
    public function procesarReservaCompleta(array $data, $usuarioLogueado) {

        // Usamos DB::transaction para asegurar la atomicidad (si algo falla, se hace rollback automático)
        return DB::transaction(function () use ($data, $usuarioLogueado) {

            // 1. DETECTAR SI EL COMPRADOR ESTÁ LOGUEADO
            $idPersonaComprador = null;

            if ($usuarioLogueado && !empty($usuarioLogueado->persona_id)) {
                $idPersonaComprador = $usuarioLogueado->persona_id;
            } else {
                // Caso Invitado: Registramos/Buscamos a la primera persona del formulario
                $primerPasajeroData = $data['pasajeros'][0]['datos'];
                $titularInvitado = $this->personaService->obtenerORegistrar($primerPasajeroData);
                $idPersonaComprador = $titularInvitado->id;
            }

            // 2. Registrar u obtener el Vuelo localmente (Usando tus datos corregidos)
            $vuelo = Vuelo::firstOrCreate(
                [
                    'codigo_vuelo' => $data['vuelo_datos']['codigo_vuelo'],
                    'origen'       => substr($data['vuelo_datos']['origen'], 0, 3),
                    'destino'      => substr($data['vuelo_datos']['destino'], 0, 3),
                    'fecha_salida' => $data['vuelo_datos']['fecha_salida']
                ],
                [
                    'fecha_llegada' => $data['vuelo_datos']['fecha_llegada'],
                    'distancia_km'  => $data['vuelo_datos']['distancia_km'],
                    'precio'        => $data['vuelo_datos']['precio'],
                    'avion_id'      => $data['vuelo_datos']['avion_id'] ?? 1,
                    'is_active'     => true
                ]
            );

            // 3. Crear la Cabecera de la Reserva local
            $reserva = $this->reservaService->crearCabecera($idPersonaComprador);

            if (!$reserva || is_null($reserva->id)) {
                throw new \Exception("No se pudo persistir la cabecera de la Reserva. Revisá el fillable de Reserva.");
            }

            $montoTotalInversion = 0;

            // 4. Procesar Pasajeros y emitir Pasajes individuales
            foreach ($data['pasajeros'] as $item) {

                $pasajeroReal = $this->personaService->obtenerORegistrar($item['datos']);

                if (!$pasajeroReal || is_null($pasajeroReal->id)) {
                    throw new \Exception("Falló el registro del pasajero con DNI: " . $item['datos']['nro_documento']);
                }

                $costosTicket = [
                    'base'           => $vuelo->precio,
                    'peso_equipaje'  => $item['peso_equipaje_extra'] ?? 0.00,
                    'costo_equipaje' => $item['costo_equipaje_extra'] ?? 0.00,
                    'precio_asiento' => $item['precio_asiento_extra'] ?? 0.00,
                ];

                // Emitir Pasaje vinculando las claves correctas
                $pasaje = $this->pasajeService->emitirPasaje($reserva->id, $pasajeroReal->id, $costosTicket);

                if (!$pasaje || is_null($pasaje->id)) {
                    throw new \Exception("No se pudo emitir el modelo Pasaje.");
                }

                $montoTotalInversion += $pasaje->precio_total_pasaje;

                // Vincular tramo en la intermedia 'pasaje_vuelo'
                $this->pasajeVueloService->vincularTramoAsiento($pasaje->id, $vuelo->id, $item['id_asiento']);
            }

            // 5. Procesar el Pago correspondiente
            $pago = $this->pagoService->procesarPagoTransaccion($reserva->id, $data['metodo_pago_id'], $montoTotalInversion);

            if ($pago && $pago->estado_pago === 'aprobado') {
                $this->reservaService->confirmarReserva($reserva);
            }

            // Retornamos los datos clave estructurados en un array para que el controlador arme la respuesta JSON
            return [
                'id_reserva'     => $reserva->id,
                'vuelo_id_local' => $vuelo->id,
                'monto_total'    => $montoTotalInversion
            ];
        });
    }
}
