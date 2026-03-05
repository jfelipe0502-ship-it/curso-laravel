<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $table = 'empleados'; // Nombre de la tabla en la base de datos

    protected $fillable = [
        'nombre',
        'puesto',
        'departamento',
        'email',
        'telefono',
        'estatus',
        'fecha_ingreso',
    ];
}
