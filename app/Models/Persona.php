<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model {
    // Nombre de la tabla si no sigue el plural en inglés (opcional pero seguro)
    protected $table = 'personas';

    // Columnas habilitadas para que firstOrCreate pueda escribir en la base de datos
    protected $fillable = [
        'tipo_documento',
        'nro_documento',
        'nombre',
        'apellido',
        'email',
        'telefono',
        'fechanac'
    ];
    /**
     * 🔗 RELACIÓN O2O: Una Persona tiene un único Usuario
     */
    public function usuario()
    {
        return $this->hasOne(User::class, 'persona_id');
    }
}
