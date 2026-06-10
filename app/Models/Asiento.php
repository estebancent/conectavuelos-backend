<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asiento extends Model
{
    use HasFactory;

    // Forzamos a que apunte a la tabla exacta de tu seeder
    protected $table = 'asientos';

    // Campos habilitados para asignación masiva
    protected $fillable = [
        'name',
        'avion_id',
        'clase_id',
        'fila',
        'letra',
        'ventana',
        'is_active'
    ];

    // Casts útiles para que Laravel convierta los tipos automáticamente al retornar JSON
    protected $casts = [
        'ventana' => 'boolean',
        'is_active' => 'boolean',
        'fila' => 'integer',
        'avion_id' => 'integer',
        'clase_id' => 'integer'
    ];

    /**
     * Relación: Un asiento pertenece a un Avión.
     */

    /**
 * Relación: Un avión tiene muchos asientos.
 */
public function asientos()
{
    return $this->hasMany(Asiento::class, 'avion_id');
}
// Relación inversa: Un asiento pertenece a un Avión
    public function avion()
    {
        return $this->belongsTo(Avion::class, 'avion_id');
    }

    // Relación con la Clase (Primera, Business, Económica)
    public function clase()
    {
        return $this->belongsTo(Clase::class, 'clase_id');
    }
}
