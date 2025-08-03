<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EquipoDeTrabajo extends Model
{
    use HasFactory;

    protected $fillable = ['equipo', 'vehiculo_id'];

    public function tecnicos()
    {
        return $this->belongsToMany(Tecnico::class, 'equipo_tecnicos', 'equipo_de_trabajo_id', 'tecnico_id');
    }

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class);
    }
}
