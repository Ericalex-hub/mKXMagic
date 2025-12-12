<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criatura extends Model {
    protected $fillable = [
        'nombre',
        'especie_magica',
        'temperamento',
        'poderes_especiales',
        'dieta',
        'precio_hora',
    ];

    public function contratos() {
        return $this->hasMany(Contrato::class);
    }

    public function habilidades() {
        return $this->belongsToMany(Habilidad::class, 'habilidades_criatura', 'criaturas_id', 'habilidades_id');
    }
}
