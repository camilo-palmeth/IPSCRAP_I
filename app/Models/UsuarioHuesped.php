<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Tabla usuario_huesped: cuenta de acceso web de un huésped (siempre con rol CLIENTE). */
class UsuarioHuesped extends Model
{
    protected $table = 'usuario_huesped';
    protected $primaryKey = 'id_usuario_huesped';
    public $timestamps = false;

    protected $fillable = [
        'id_huesped',
        'id_rol',
        'nombre_usuario',
        'password_hash',
        'activo',
    ];

    /** Nunca se envía el hash a las vistas. */
    protected $hidden = ['password_hash'];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function huesped(): BelongsTo
    {
        return $this->belongsTo(Huesped::class, 'id_huesped', 'id_huesped');
    }
}
