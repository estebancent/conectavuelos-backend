<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
    'persona_id',
    'fecha_reserva',
    'estado' // ◄--- Asegurate de que figure acá
];
// Si tu tabla se llama 'reservas', Laravel la detecta sola. Por las dudas aseguramos claves:
    protected $primaryKey = 'id';

    public function pasajes() {
        // Una reserva tiene muchos pasajes vinculados por 'reserva_id'
        return $this->hasMany(Pasaje::class, 'reserva_id', 'id');
    }

    public function pago() {
        // Un pago pertenece a la reserva (ajustar según el modelo Pago si usa 'reserva_id')
        return $this->hasOne(Pago::class, 'reserva_id', 'id');
    }
    // Una Reserva pertenece a una Persona (el titular que reserva)
    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class);
    }
    public function pasaje_vuelo() {
        // Relación muchos a muchos con Vuelo a través de la tabla intermedia 'pasaje_vuelo'
        return $this->belongsToMany(Vuelo::class, 'pasaje_vuelo', 'reserva_id', 'vuelo_id')
                    ->withPivot('asiento_id') // Si quieres acceder al asiento asignado en cada vuelo
                    ->withTimestamps();
    }
    public function asientos() {
        // Relación directa con Asiento a través de la tabla intermedia 'pasaje_vuelo'
        return $this->belongsToMany(Asiento::class, 'pasaje_vuelo', 'reserva_id', 'asiento_id')
                    ->withTimestamps();
    }
    // Una Reserva puede registrar varios intentos de Pago (ej: si uno fue rechazado)
    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }
}
