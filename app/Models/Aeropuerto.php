<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Aeropuerto extends Model
{

   use HasFactory; // ◄--- 2. AGREGÁ ESTA LÍNEA ADENTRO DE LA CLASE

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
