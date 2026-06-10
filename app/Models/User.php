<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $with = ['role', 'persona']; // Agregamos persona al eager loading

    protected $fillable = [
        'name',       // Actúa como nombre_usuario
        'password',
        'persona_id',
        'role_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', // 🔥 Auto-hashea la contraseña automáticamente
            'is_active' => 'boolean',
        ];
    }

    /**
     * 🔗 RELACIÓN: Un Usuario pertenece a una Persona
     */
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'persona_id');
    }

    /**
     * 🔗 RELACIÓN: Un Usuario pertenece a un Role
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * 🔠 Iniciales del usuario
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    /**
     * 🔐 Roles Helpers
     */
    public function isAdmin(): bool { return $this->role?->name === 'admin'; }
    public function isEmployee(): bool { return $this->role?->name === 'employee'; }
    public function isClient(): bool { return $this->role?->name === 'client'; }
}
