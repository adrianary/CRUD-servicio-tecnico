<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tecnico extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'especialidad', 'telefono', 'email'];

    public function equiposDeTrabajo()
    {
        return $this->belongsToMany(
            \App\Models\EquipoDeTrabajo::class,
            'equipo_tecnicos',
            'tecnico_id',
            'equipo_de_trabajo_id'
        );
    }
}



