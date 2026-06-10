<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
      use HasFactory;

    protected $table = 'pagos';

    // 🛑 AGREGAMOS LAS LLAVES FORÁNEAS Y CAMPOS FALTANTES
    protected $fillable = [
        'reserva_id',      // ◄--- Crucial para que no llegue null a Postgres
        'metodo_pago_id',  // ◄--- Crucial para vincular cómo pagó
        'monto',
        'estado_pago',
        'fecha_pago'
    ];
    // Un Pago corresponde a una única Reserva
    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }

    // Un Pago se realiza con un Método de Pago específico
    public function metodoPago(): BelongsTo
    {
        return $this->belongsTo(MetodoPago::class);
    }
}
