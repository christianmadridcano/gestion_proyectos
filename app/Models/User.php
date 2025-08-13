<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relación con proyectos
    public function proyectos()
    {
        return $this->hasMany(\App\Models\Proyecto::class, 'created_by');
    }

    // Identificador para JWT
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // Claims adicionales para JWT
    public function getJWTCustomClaims()
    {
        return [];
    }
}
