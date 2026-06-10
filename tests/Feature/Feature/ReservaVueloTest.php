<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Vuelo;
use App\Models\Persona;
use App\Models\Reserva;
use App\Models\Pasaje;
use Illuminate\Support\Facades\DB;
use App\Services\PasajeService;

class ReservaVueloTest extends TestCase
{
    use RefreshDatabase;

    // Ejecuta tus seeders automáticos para poblar asientos y métodos de pago reales
    protected $seed = true;

    /**
     * CP: Registrar una reserva de vuelo de forma exitosa.
     */
    public function test_un_usuario_puede_realizar_una_reserva_exitosamente(): void
    {
        // Traemos datos reales inyectados por tu DatabaseSeeder
        $metodoPagoId = DB::table('metodos_pago')->value('id') ?? 1;
        $asientoId = DB::table('asientos')->value('id') ?? 1;

        $payload = [
            'vuelo_id' => 1,
            'vuelo_datos' => [
                'codigo_vuelo' => 'AR1234', // ◄--- SOLUCIÓN: Agregado para cumplir restricción NOT NULL
                'origen' => 'CNQ',
                'destino' => 'AEP',
                'precio' => 150000.00,
                'avion_id' => 1,
                'fecha_salida' => '2026-08-10 14:00:00',
                'fecha_llegada' => '2026-08-10 15:30:00',
                'distancia_km' => 850
            ],
            'metodo_pago_id' => $metodoPagoId,
            'pasajeros' => [
                [
                    'datos' => [
                        'nro_documento' => 38123456,
                        'nombre' => 'Esteban',
                        'apellido' => 'Centurión',
                        'email' => 'esteban@test.com',
                        'fechanac' => '1995-04-12',
                        'tipo_documento' => 'DNI'
                    ],
                    'id_asiento' => $asientoId,
                    'peso_equipaje_extra' => 0,
                    'costo_equipaje_extra' => 0,
                    'precio_asiento_extra' => 0
                ]
            ]
        ];
        $response = $this->postJson('/api/reservas', $payload);

        if ($response->status() !== 201) {
            $response->dump();
        }

        $response->assertStatus(201)
                 ->assertJsonPath('success', true);
    }

    /**
     * CP: Rechazar reserva por campos obligatorios faltantes.
     */
    public function test_reserva_falla_por_campos_invalidos_o_faltantes(): void
    {
        $payload = [
            'vuelo_id' => 1,
            'vuelo_datos' => [
                'origen' => 'CNQ'
            ],
            'pasajeros' => []
        ];

        $response = $this->postJson('/api/reservas', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['vuelo_datos.destino', 'metodo_pago_id', 'pasajeros']);
    }

    /**
     * CP: Rechazar reserva por conflicto de asiento ya ocupado.
     */
    public function test_reserva_falla_si_el_asiento_ya_esta_ocupado_en_el_mismo_vuelo(): void
    {
        $metodoPagoId = DB::table('metodos_pago')->value('id') ?? 1;
        $asientoId = DB::table('asientos')->value('id') ?? 1;

        $persona = Persona::create([
            'nro_documento' => 44111222, 'tipo_documento' => 'DNI',
            'nombre' => 'Juan', 'apellido' => 'Perez', 'email' => 'juan@test.com'
        ]);

        $reservaBase = Reserva::create([
            'persona_id' => $persona->id, 'fecha_reserva' => now(), 'estado' => 'confirmada'
        ]);

        // ◄--- SOLUCIÓN: Agregado el 'codigo_vuelo' en la creación manual del objeto mock de prueba
        $vueloFicticio = Vuelo::create([
            'codigo_vuelo' => 'AR5678',
            'origen' => 'CNQ', 'destino' => 'AEP', 'fecha_salida' => '2026-09-01 09:00:00',
            'fecha_llegada' => '2026-09-01 10:30:00', 'distancia_km' => 850, 'precio' => 120000,
            'avion_id' => 1, 'is_active' => true
        ]);

        $pasajeService = new PasajeService();
        $pasaje = $pasajeService->emitirPasaje($reservaBase->id, $persona->id, [
            'base' => 120000, 'peso_equipaje' => 0, 'costo_equipaje' => 0, 'precio_asiento' => 0
        ]);

        DB::table('pasaje_vuelo')->insert([
            'pasaje_id' => $pasaje->id,
            'vuelo_id' => $vueloFicticio->id,
            'asiento_id' => $asientoId,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $payload = [
            'vuelo_id' => $vueloFicticio->id,
            'vuelo_datos' => [
                'codigo_vuelo' => 'AR5678', // Agregado en el request de duplicación
                'origen' => 'CNQ', 'destino' => 'AEP', 'precio' => 120000, 'avion_id' => 1,
                'fecha_salida' => '2026-09-01 09:00:00', 'fecha_llegada' => '2026-09-01 10:30:00', 'distancia_km' => 850
            ],
            'metodo_pago_id' => $metodoPagoId,
            'pasajeros' => [
                [
                    'datos' => ['nro_documento' => 40999999, 'nombre' => 'Pedro', 'apellido' => 'Gómez', 'email' => 'pedro@test.com'],
                    'id_asiento' => $asientoId
                ]
            ]
        ];

        $response = $this->postJson('/api/reservas', $payload);

        // En tests/Feature/ReservaVueloTest.php
          $response->assertStatus(422)
         ->assertJsonPath('success', false)
         ->assertJsonFragment(['error_real_bd' => 'Asiento ya reservado, registre otro asiento.']); // ➔ Modificado acá

    }
}
