<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/** Tabla huesped. El tipo de documento 'ANON' marca a un huésped cuyos datos fueron anonimizados. */
class Huesped extends Model
{
    protected $table = 'huesped';
    protected $primaryKey = 'id_huesped';
    public $timestamps = false;

    protected $fillable = [
        'tipo_documento',
        'numero_documento',
        'nombres',
        'apellidos',
        'telefono',
        'correo',
    ];

    public function cuenta(): HasOne
    {
        return $this->hasOne(UsuarioHuesped::class, 'id_huesped', 'id_huesped');
    }
}
