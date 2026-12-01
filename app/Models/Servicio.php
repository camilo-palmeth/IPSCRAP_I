<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Tabla servicio. La columna 'estado' indica si el servicio está activo. */
class Servicio extends Model
{
    protected $table = 'servicio';
    protected $primaryKey = 'id_servicio';
    public $timestamps = false;

    protected $fillable = [
        'nombre_servicio',
        'descripcion_servicio',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    public function tarifas(): HasMany
    {
        return $this->hasMany(TarifaServicio::class, 'id_servicio', 'id_servicio');
    }
}
