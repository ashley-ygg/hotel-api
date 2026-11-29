<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservacion extends Model
{
    protected $table = 'reservaciones';

    protected $fillable = [
        'habitacion_id',
        'huesped_id',
        'fecha_entrada',
        'fecha_salida',
        'estatus',
    ];

    public function habitacion(): BelongsTo
    {
        return $this->belongsTo(Habitacion::class);
    }

    public function huesped(): BelongsTo
    {
        return $this->belongsTo(Huesped::class);
    }
}