<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Proyecto extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'proyectos';

    // Campos que se pueden asignar masivamente
    protected $fillable = ['nombre','fecha_inicio','estado','responsable','monto','created_by'];

    // Cast de atributos
    protected $casts = [
        'fecha_inicio' => 'date',
        'monto'        => 'decimal:2',
    ];

    // Relación: un proyecto pertenece a un usuario (creador)
    public function creador()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }
}
