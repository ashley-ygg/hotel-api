<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Habitacion extends Model
{
    protected $table = 'habitaciones';

    protected $fillable = [
        'numero',
        'tipo',
        'capacidad',
        'precio_noche',
        'piso',
    ];

    protected $appends = ['disponible'];

    protected function casts(): array
    {
        return [
            'precio_noche' => 'decimal:2',
        ];
    }

    public function getDisponibleAttribute(): bool
    {
        return !$this->reservaciones()
            ->whereIn('estatus', ['pendiente', 'confirmada'])
            ->whereDate('fecha_entrada', '<=', today())
            ->whereDate('fecha_salida', '>', today())
            ->exists();
    }

    public function reservaciones(): HasMany
    {
        return $this->hasMany(Reservacion::class);
    }

    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class, 'habitacion_servicio');
    }
}