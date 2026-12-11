<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    use HasFactory;

    // Tabla a la que referenciamos
    protected $table = "roles";

    // Campos de asignacion masiva
    protected $fillable = [
        'rol_nombre',
        'rol_descripcion'
    ];

    // Relacion con usuarios
    public function usuarios()
    {
        return $this->hasMany(Usuario::class);
    }
}
