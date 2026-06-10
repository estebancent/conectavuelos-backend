<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MetodoPago extends Model
{
    use HasFactory;

    protected $table = 'metodos_pago';

    // Tu migración solo tiene 'name', por ende solo habilitamos ese campo
    protected $fillable = [
        'name'
    ];

    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'metodo_pago_id');
    }
}
