<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mago extends Model {
    protected $fillable = ['nombre', 'nivel_hechiceria', 'especialidad', 'reputacion'];

    function contratos(): HasMany {
        return $this->hasMany('App\Models\Contrato', 'mago_id');
    }
}