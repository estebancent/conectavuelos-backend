<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Pais extends Model
{
    use HasFactory;
    protected $table = 'paises';
    protected $fillable = ['name'];

    public function provincias(): HasMany
    {
        return $this->hasMany(Provincia::class);
    }
}
