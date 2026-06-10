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
        Schema::create('vuelos', function (Blueprint $table) {
            $table->id(); // Laravel usa id por defecto
            $table->string('codigo_vuelo', 10)->unique(); // Ej: "AV1234"
            $table->dateTime('fecha_salida');
            $table->dateTime('fecha_llegada');
            $table->integer('distancia_km');
            $table->decimal('precio', 10, 2);
            $table->char('origen', 3);
            $table->char('destino', 3);
            $table->foreignId('avion_id')->constrained('aviones')->onDelete('restrict');

            // Relación manual por ser char(3)
            $table->foreign('origen')->references('cod_iata')->on('aeropuertos');
            $table->foreign('destino')->references('cod_iata')->on('aeropuertos');

            $table->boolean('is_active')->default(true);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vuelos');
    }
};
