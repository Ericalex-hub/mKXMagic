<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contrato extends Model {
    protected $fillable = ['criatura_id', 'mago_id', 'tarea', 'duracion_horas', 'fecha_contrato', 'calificacion'];

    function criatura(): BelongsTo {
        return $this->belongsTo('App\Models\Criatura', 'criatura_id');
    }

    function mago(): BelongsTo {
        return $this->belongsTo('App\Models\Mago', 'mago_id');
    }
}