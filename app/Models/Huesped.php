<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Huesped extends Model
{
    protected $table = 'huespedes';

    protected $fillable = ['nombre', 'correo', 'telefono'];

    public function reservaciones(): HasMany
    {
        return $this->hasMany(Reservacion::class);
    }
}