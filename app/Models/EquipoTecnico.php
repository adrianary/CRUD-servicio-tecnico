<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EquipoTecnico extends Model
{
    use HasFactory;

    protected $fillable = ['equipo_de_trabajo_id', 'tecnico_id', 'vehiculo_id'];

    public function tecnico()
    {
        return $this->belongsTo(Tecnico::class);
    }

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class);
    }

    public function equipo()
    {
        return $this->belongsTo(EquipoDeTrabajo::class, 'equipo_de_trabajo_id');
    }
}

