<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'apellido', 'direccion', 'contacto'];

    public function ordenes()
    {
        return $this->hasMany(OrdenTrabajo::class);
    }
}
