<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Padre extends Model
{
    protected $table = 'padre';
    protected $primaryKey = 'id_padre';
    public $timestamps = false;

    // Un padre tiene muchos hijos (estudiantes)
    public function hijos()
    {
        return $this->hasMany(Estudiante::class,'id_padre','id_padre');
        // 'ci_padre' es la columna en la tabla estudiante que guarda el CI del padre
    }

}