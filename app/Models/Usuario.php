<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Usuario extends Model
{
    use HasFactory, SoftDeletes;

    // Tabla a la que referenciamos
    protected $table = "usuarios";
    
    // Campos de asignacion masiva
    protected $fillable = [
        'nombre_usuario',
        'gmail',
        'telefono',
        'password',
        'estado', 
        'rol_id'
    ];

    // Ocultamos los valores
    protected $hidden = [
        'password'
    ];

    // Casteamos la password
    protected function casts(): array 
    {
        return [
            'password' => 'hashed'
        ];
    }

    // Relacion con los roles
    public function rol()
    {
        return $this->belongsTo(Rol::class);
    }
}
