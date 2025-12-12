<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Habilidad extends Model {
    protected $table = 'habilidades';
    protected $fillable = ['nombre'];

    function criaturas(): BelongsToMany {
        return $this->belongsToMany('App\Models\Criatura', 'habilidades_criatura', 'habilidades_id', 'criaturas_id');
    }
}