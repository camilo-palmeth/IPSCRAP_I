<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Tabla tarifa_servicio: precio de un servicio en una temporada. */
class TarifaServicio extends Model
{
    protected $table = 'tarifa_servicio';
    protected $primaryKey = 'id_tarifa_servicio';
    public $timestamps = false;

    protected $fillable = [
        'id_servicio',
        'id_temporada',
        'precio_servicio',
    ];

    public function servicio(): BelongsTo
    {
        return $this->belongsTo(Servicio::class, 'id_servicio', 'id_servicio');
    }

    public function temporada(): BelongsTo
    {
        return $this->belongsTo(Temporada::class, 'id_temporada', 'id_temporada');
    }
}
