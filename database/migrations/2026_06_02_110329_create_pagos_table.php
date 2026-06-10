<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            // CASCADE: Si se elimina una reserva en estado borrador o de prueba, el pago se limpia solo.
            $table->foreignId('reserva_id') ->constrained('reservas')->onDelete('cascade');
            // RESTRICT: No permitimos que se borre un método de pago (ej. Tarjeta de Crédito) si ya tiene pagos registrados.
            $table->foreignId('metodo_pago_id')->constrained('metodos_pago')->onDelete('restrict');
            // Nullable porque al crearse la reserva e ir a la pasarela, el pago arranca "pendiente" sin fecha exacta.
            $table->dateTime('fecha_pago')->nullable();
            // Monto total de la transacción (la suma de todos los pasajes_vuelos de esa reserva).
            $table->decimal('monto', 10, 2);
            // Estados del flujo: 'pendiente', 'aprobado', 'rechazado' (ej. Plan Z de Naranja X, débito, etc.)
            $table->string('estado_pago')->default('pendiente');


            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
