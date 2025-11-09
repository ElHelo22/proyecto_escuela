<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aula extends Model
{
    protected $table = 'aula';
    protected $primaryKey = 'id_aula';
    public $timestamps = false;

    public function materias() {
        return $this->belongsToMany(Materia::class, 'materia_aula', 'id_aula', 'id_materia');
    }

    public function horarios() {
        return $this->hasMany(Horario::class, 'id_aula');
    }
}
