<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProcedimientosPostgresTest extends TestCase
{
    // Vacía la base de datos de pruebas antes de correr los tests y ejecuta las migraciones
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. ESPACIOS GEOGRÁFICOS AUTOMÁTICOS (Con tus factories)
        \App\Models\Aeropuerto::factory()->create(['cod_iata' => 'CNQ', 'name' => 'Corrientes']);
        \App\Models\Aeropuerto::factory()->create(['cod_iata' => 'AEP', 'name' => 'Aeroparque']);

        // 2. INFRAESTRUCTURA DEL VUELO: Aerolínea, Avión y Clase
        // ➔ SOLUCIÓN AL ERROR: Creamos la aerolínea con ID 1 que pide el avión
        DB::table('aerolineas')->insertOrIgnore([
            'id' => 1,
            'name' => 'Aerolínea de Test',
            'created_at' => now(), 'updated_at' => now()
        ]);

        DB::table('aviones')->insertOrIgnore([
            'id' => 1,
            'modelo' => 'Boeing 737 Test',
            'is_active' => true,
            'aerolinea_id' => 1,
            'created_at' => now(), 'updated_at' => now()
        ]);

        DB::table('clases')->insertOrIgnore([
            'id' => 1, 'name' => 'Económica', 'created_at' => now(), 'updated_at' => now()
        ]);

        // 3. VUELO FIJO CON TU FACTORY
        \App\Models\Vuelo::factory()->create([
            'id' => 5,
            'origen' => 'CNQ',
            'destino' => 'AEP',
            'avion_id' => 1
        ]);

        // 4. ASIENTO ASOCIADO
        DB::table('asientos')->insertOrIgnore([
            'id' => 45, 'name' => '45A', 'fila' => 15, 'letra' => 'A', 'ventana' => true, 'is_active' => true, 'avion_id' => 1, 'clase_id' => 1, 'created_at' => now(), 'updated_at' => now()
        ]);

        // 5. CLIENTE, RESERVA Y PASAJES (Mocks fijos para tus funciones)
        DB::table('personas')->insertOrIgnore([
            'id' => 10, 'nombre' => 'Esteban', 'apellido' => 'Centurión', 'nro_documento' => '42333444', 'email' => 'esteban@correo.com', 'created_at' => now(), 'updated_at' => now()
        ]);

        DB::table('reservas')->insertOrIgnore([
            'id' => 120, 'persona_id' => 10, 'fecha_reserva' => now(), 'estado' => 'pendiente', 'created_at' => now(), 'updated_at' => now()
        ]);

        DB::table('pasajes')->insertOrIgnore([
            'id' => 10, 'reserva_id' => 120, 'persona_id' => 10, 'numero_ticket' => 'TCK-TEST1234', 'precio_base_vuelo' => 45000.00, 'precio_total_pasaje' => 45000.00, 'fecha_emision' => now(), 'created_at' => now(), 'updated_at' => now()
        ]);

        DB::table('pasajes')->insertOrIgnore([
            'id' => 11, 'reserva_id' => 120, 'persona_id' => 10, 'numero_ticket' => 'TCK-TEST5678', 'precio_base_vuelo' => 45000.00, 'precio_total_pasaje' => 45000.00, 'fecha_emision' => now(), 'created_at' => now(), 'updated_at' => now()
        ]);
    }

    /* =========================================================================
       PRUEBAS UNITARIAS: PU-01 (vincular_tramo_asiento_seguro)
       ========================================================================= */

    /** @test */
    public function test_pu01_vincular_asiento_caso_exitoso()
    {
        // TC-01.1: Vinculación normal de un asiento disponible (Pasaje 10, Vuelo 5, Asiento 45)
        DB::statement('SELECT vincular_tramo_asiento_seguro(?, ?, ?)', [10, 5, 45]);

        // Verificamos que el registro efectivamente exista en la tabla intermedia
        $this->assertDatabaseHas('pasaje_vuelo', [
            'pasaje_id' => 10,
            'vuelo_id' => 5,
            'asiento_id' => 45
        ]);
    }

    /** @test */
    public function test_pu01_vincular_asiento_error_duplicado_concurrencia()
    {
        // TC-01.2: El asiento ya existe reservado en ese mismo vuelo por el pasaje 10
        DB::statement('SELECT vincular_tramo_asiento_seguro(?, ?, ?)', [10, 5, 45]);

        // Intentamos reservar el mismo asiento (45) en el mismo vuelo (5) con otro pasaje (11)
        // Esperamos que falle arrojando la excepción de Postgres capturada por Laravel
        $this->expectException(QueryException::class);

        try {
            DB::statement('SELECT vincular_tramo_asiento_seguro(?, ?, ?)', [11, 5, 45]);
        } catch (QueryException $e) {
            // Evaluamos que Postgres devuelva explícitamente el código de conflicto de unicidad
            $this->assertEquals('23505', $e->getCode());
            throw $e;
        }
    }

    /* =========================================================================
       PRUEBAS UNITARIAS: PU-02 (calcular_precio_total_pasaje)
       ========================================================================= */

    /** @test */
    public function test_pu02_calcular_precio_total_con_adicionales()
    {
        // TC-02.1: Vuelo base (45000) + Equipaje Extra (12000) + Asiento (0)
        $resultado = DB::select('SELECT calcular_precio_total_pasaje(?, ?, ?) as total', [45000.00, 12000.00, 0.00]);

        $this->assertEquals(57000.00, $resultado[0]->total);
    }

    /** @test */
    public function test_pu02_calcular_precio_total_con_valores_null()
    {
        // TC-02.3: Control de valores nulos (La función aplica COALESCE internamente)
        $resultado = DB::select('SELECT calcular_precio_total_pasaje(?, ?, ?) as total', [50000.00, null, null]);

        $this->assertEquals(50000.00, $resultado[0]->total);
    }

    /* =========================================================================
       PRUEBAS UNITARIAS: PU-03 (confirmar_reserva_proc)
       ========================================================================= */

    /** @test */
    public function test_pu03_procedimiento_confirmar_reserva_exitoso()
    {
        // TC-03.1: Confirmación de una reserva existente en estado 'pendiente' (ID: 120)
        DB::statement('CALL confirmar_reserva_proc(?)', [120]);

        // Verificamos que el estado en la base de datos haya mutado a 'confirmada'
        $this->assertDatabaseHas('reservas', [
            'id' => 120,
            'estado' => 'confirmada'
        ]);
    }
}
