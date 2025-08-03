<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vehiculo extends Model
{
    use HasFactory;

    protected $fillable = ['marca', 'modelo', 'patente', 'anio', 'imagen'];

    public function equipoTecnicos()
    {
        return $this->hasMany(\App\Models\EquipoTecnico::class, 'vehiculo_id');
    }

    public function getDescripcionAttribute()
    {
        return "{$this->marca} {$this->modelo} ({$this->patente})";
    }
}

