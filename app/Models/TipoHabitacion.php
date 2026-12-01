<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Tabla tipo_habitacion. */
class TipoHabitacion extends Model
{
    protected $table = 'tipo_habitacion';
    protected $primaryKey = 'id_tipo_habitacion';
    public $timestamps = false;

    protected $fillable = [
        'tipo_habitacion',
        'descripcion',
        'capacidad_min',
        'capacidad_max',
    ];

    public function habitaciones(): HasMany
    {
        return $this->hasMany(Habitacion::class, 'id_tipo_habitacion', 'id_tipo_habitacion');
    }
}
