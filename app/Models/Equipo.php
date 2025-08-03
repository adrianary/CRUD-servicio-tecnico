<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Equipo extends Model
{
    use HasFactory;

    protected $fillable = ['nombre'];

    public function ordenes()
    {
        return $this->hasMany(OrdenTrabajo::class);
    }
}
