<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Servicio extends Model
{
    protected $table = 'servicios';

    protected $fillable = ['nombre', 'precio'];

    public function habitaciones(): BelongsToMany
    {
        return $this->belongsToMany(Habitacion::class, 'habitacion_servicio');
    }
}