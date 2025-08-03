<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrdenTrabajo extends Model
{
    use HasFactory;

    protected $table = 'ordenes_de_trabajo';

    protected $fillable = [
        'estado',
        'fecha_creacion',
        'cliente_id',
        'equipo_de_trabajo_id',
        'tarea_realizar',
        'numero_de_orden',
    ];

    protected static function booted()
    {
        static::creating(function ($orden) {
            $ultimoId = self::max('id') ?? 0;
            $orden->numero_de_orden = 'OT-' . str_pad($ultimoId + 1, 4, '0', STR_PAD_LEFT);
        });
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function equipoDeTrabajo()
    {
        return $this->belongsTo(EquipoDeTrabajo::class, 'equipo_de_trabajo_id');
    }

    public function equipoTecnicos()
    {
        return $this->hasMany(EquipoTecnico::class, 'equipo_de_trabajo_id', 'equipo_de_trabajo_id');
    }

    public function vehiculo()
    {
        return $this->equipoDeTrabajo?->vehiculo;
    }
}

