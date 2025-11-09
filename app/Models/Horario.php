<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $table = 'horario';
    protected $primaryKey = 'id_horario';
    public $timestamps = false;

    public function aula() {
        return $this->belongsTo(Aula::class, 'id_aula','id_aula');
    }
}
