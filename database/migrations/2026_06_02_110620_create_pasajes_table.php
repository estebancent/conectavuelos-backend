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
        // 2. Tabla PASAJES (Cascade: Si muere la reserva, mueren sus pasajes)
        Schema::create('pasajes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reserva_id')->constrained('reservas')->onDelete('cascade');
            $table->foreignId('persona_id')->constrained('personas')->onDelete('restrict');
            $table->string('numero_ticket')->unique();
            $table->decimal('peso_equipaje_extra', 5, 2)->default(0.00);
            $table->dateTime('fecha_emision')->useCurrent();
            $table->decimal('costo_equipaje_extra', 10, 2)->default(0.00);
            $table->decimal('precio_base_vuelo', 10, 2);
            $table->decimal('precio_asiento_extra', 10, 2)->default(0.00);
            $table->decimal('precio_total_pasaje', 10, 2);

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasajes');
    }
};
