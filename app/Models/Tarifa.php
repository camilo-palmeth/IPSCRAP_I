<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Tabla tarifa: precio por noche según tipo de habitación, temporada y cantidad de personas. */
class Tarifa extends Model
{
    protected $table = 'tarifa';
    protected $primaryKey = 'id_tarifa';
    public $timestamps = false;

    protected $fillable = [
        'id_tipo_habitacion',
        'id_temporada',
        'cantidad_personas',
        'precio_noche',
    ];

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(TipoHabitacion::class, 'id_tipo_habitacion', 'id_tipo_habitacion');
    }

    public function temporada(): BelongsTo
    {
        return $this->belongsTo(Temporada::class, 'id_temporada', 'id_temporada');
    }
}
