<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
class Pasaje extends Model
{
    use HasFactory;

    // Oblzamos a que apunte a tu tabla real de pgAdmin
    protected $table = 'pasajes';

    // 🛑 IMPORTANTE: Todos los campos que usás en PasajeService::emitirPasaje
    protected $fillable = [
        'reserva_id',          // Postgres real
        'persona_id',          // Postgres real
        'numero_ticket',
        'precio_base_vuelo',
        'peso_equipaje_extra',
        'costo_equipaje_extra',
        'precio_asiento_extra',
        'precio_total_pasaje',
        'fecha_emision'
    ];

   protected $primaryKey = 'id';

    // Relación con los Pasajes emitidos en esta compra
    public function pasajes()
    {
        return $this->hasMany(Pasaje::class, 'reserva_id');
    }

    // Relación con el Pago de la reserva
    public function pago()
    {
        return $this->hasOne(Pago::class, 'reserva_id');
    }

    // Relación con la Persona que realizó la compra
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }

    public function vuelos() {
    // Tu relación belongsToMany original, le sumamos el withPivot
    return $this->belongsToMany(Vuelo::class, 'pasaje_vuelo', 'pasaje_id', 'vuelo_id')
                ->withPivot('asiento_id'); // 👈 Le avisamos a Laravel que cargue este ID
}
    // Un Pasaje corresponde a una Reserva específica
    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }

    // RELACIÓN MUCHOS A MUCHOS: Un pasaje puede pasar por varios vuelos (escalas)
    // Usamos ->withPivot('asiento_id') para poder acceder al asiento asignado en cada tramo
    public function vuelos2(): BelongsToMany
    {
        return $this->belongsToMany(Vuelo::class, 'pasaje_vuelo')
                    ->withPivot('asiento_id')
                    ->withTimestamps();
    }
}
