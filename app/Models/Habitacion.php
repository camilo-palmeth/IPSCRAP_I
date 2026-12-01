<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Tabla habitacion.
 * id_estado_habitacion NO es asignable en masa: el estado se cambia con
 * sp_actualizar_estado_habitacion (ver HabitacionRepository::updateEstado).
 */
class Habitacion extends Model
{
    protected $table = 'habitacion';
    protected $primaryKey = 'id_habitacion';
    public $timestamps = false;

    protected $fillable = [
        'id_tipo_habitacion',
        'torre',
        'piso',
        'numero_habitacion',
    ];

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(TipoHabitacion::class, 'id_tipo_habitacion', 'id_tipo_habitacion');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoHabitacion::class, 'id_estado_habitacion', 'id_estado_habitacion');
    }
}
