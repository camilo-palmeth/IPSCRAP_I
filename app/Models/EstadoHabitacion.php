<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Tabla estado_habitacion. Catálogo de solo lectura: los tres estados están fijados
 * en sp_actualizar_estado_habitacion, por eso no tiene campos asignables.
 */
class EstadoHabitacion extends Model
{
    protected $table = 'estado_habitacion';
    protected $primaryKey = 'id_estado_habitacion';
    public $timestamps = false;

    protected $fillable = [];

    public function habitaciones(): HasMany
    {
        return $this->hasMany(Habitacion::class, 'id_estado_habitacion', 'id_estado_habitacion');
    }
}
