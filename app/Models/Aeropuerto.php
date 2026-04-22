<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aeropuerto extends Model
{
    protected $table = 'aeropuertos';

    // Avisamos que la PK no es "id"
    protected $primaryKey = 'cod_iata';

    // Avisamos que no es un número autoincremental
    public $incrementing = false;

    // Avisamos que la clave es un String
    protected $keyType = 'string';

    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class);
    }
}
