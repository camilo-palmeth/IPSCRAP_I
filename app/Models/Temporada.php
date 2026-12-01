<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Tabla temporada. Las fechas no pueden cruzarse con otra temporada (lo valida un trigger de MySQL). */
class Temporada extends Model
{
    protected $table = 'temporada';
    protected $primaryKey = 'id_temporada';
    public $timestamps = false;

    protected $fillable = [
        'nombre_temporada',
        'fecha_inicio',
        'fecha_fin',
    ];

    public function tarifas(): HasMany
    {
        return $this->hasMany(Tarifa::class, 'id_temporada', 'id_temporada');
    }
}
