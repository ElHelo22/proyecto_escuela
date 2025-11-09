<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class Estudiante extends Model
{
    protected $table = 'estudiante';
    protected $primaryKey = 'id_estudiante';
    public $timestamps = false;

    protected $fillable = [
        'ci', 'nombres', 'ap_paterno', 'ap_materno', 'rude', 'grado', 'id_padre'
    ];

    public function materias() {
    return $this->belongsToMany(Materia::class, 'estudiante_materia', 'id_estudiante', 'id_materia');
    }

    public function padre()
    {
        return $this->hasOne(Padre::class,'id_padre','id_padre');
    }
}
