<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vuelo extends Model
{
    use HasFactory;

    // Obligamos a que apunte a tu tabla de PostgreSQL
    protected $table = 'vuelos';

    // 🛑 AGREGAMOS LOS CAMPOS PERMITIDOS PARA ASIGNACIÓN MASIVA
    protected $fillable = [
        'codigo_vuelo',
        'origen',
        'destino',
        'fecha_salida',
        'fecha_llegada',
        'distancia_km',
        'precio',
        'avion_id',
        'is_active'
    ];

      public function pasajes(): BelongsToMany
    {
        return $this->belongsToMany(Pasaje::class, 'pasaje_vuelo')
                    ->withPivot('asiento_id')
                    ->withTimestamps();
    }
}
