<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    protected $table = 'materia';
    protected $primaryKey = 'id_materia';
    public $timestamps = false;

    public function estudiantes() {
    return $this->belongsToMany(Estudiante::class, 'estudiante_materia', 'id_materia', 'id_estudiante');
    }



    public function aulas() {
        return $this->belongsToMany(Aula::class, 'materia_aula', 'id_materia', 'id_aula');
    }

    public function docente()
    {
        return $this->hasMany(Docente::class, 'id_materia', 'id_materia');
    }
}
