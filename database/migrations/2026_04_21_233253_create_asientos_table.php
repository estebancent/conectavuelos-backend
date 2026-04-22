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
        Schema::create('asientos', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->integer('fila');
        $table->char('letra', 1);
        $table->boolean('ventana')->default(false);
        $table->boolean('is_active')->default(true);

        // IMPORTANTE: Un asiento debe saber a qué avión pertenece
        $table->foreignId('avion_id')->constrained('aviones')->onDelete('restrict');
        $table->foreignId('clase_id')->constrained('clases')->onDelete('restrict');

        $table->softDeletes();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asientos');
    }
};
