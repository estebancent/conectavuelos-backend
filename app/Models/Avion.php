<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Avion extends Model
{
    use HasFactory;

    protected $table = 'aviones';

    protected $fillable = [
        'modelo',
        'aerolinea_id',
    ];

    /**
     * 🔗 RELACIÓN: Un Avión pertenece a una Aerolínea
     */
   // public function aerolinea()
    //{
      //  return $this->belongsTo(Aerolinea::class, 'aerolinea_id');
    //}
}
