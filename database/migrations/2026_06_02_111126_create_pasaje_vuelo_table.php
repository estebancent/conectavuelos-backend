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
        Schema::create('pasaje_vuelo', function (Blueprint $table) {
            // Claves foráneas siguiendo la convención estricta de Laravel (singular_id)
            $table->foreignId('pasaje_id')->constrained('pasajes')->onDelete('cascade');
            $table->foreignId('vuelo_id')->constrained('vuelos')->onDelete('restrict');
            $table->foreignId('asiento_id')->constrained('asientos')->onDelete('restrict');

            // Clave primaria compuesta pura (Sin la columna 'id' para evitar redundancias)
            $table->primary(['pasaje_id', 'vuelo_id']);

            // Restricción única: Un asiento por vuelo no se puede duplicar
            $table->unique(['vuelo_id', 'asiento_id']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasaje_vuelo');
    }
};
