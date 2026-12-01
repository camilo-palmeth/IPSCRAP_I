<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;

/** Tabla trabajador. También es el usuario que inicia sesión. Las fechas las maneja MySQL. */
class Trabajador extends Authenticatable
{
    protected $table = 'trabajador';
    protected $primaryKey = 'id_trabajador';
    public $timestamps = false;

    protected $fillable = [
        'id_rol',
        'nombre_usuario',
        'password_hash',
        'nombres',
        'apellidos',
        'correo',
        'activo',
    ];

    /** Nunca se envía el hash a las vistas. */
    protected $hidden = ['password_hash'];

    protected $casts = [
        'activo' => 'boolean',
    ];

    /** @var string[]|null permisos del rol, cargados una sola vez por petición */
    private ?array $permisosCargados = null;

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }

    /** La contraseña vive en la columna password_hash. */
    public function getAuthPassword(): string
    {
        return (string) $this->password_hash;
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    /** La tabla no tiene remember_token: se desactiva "recordarme". */
    public function getRememberTokenName(): string
    {
        return '';
    }

    /** @return string[] códigos de los permisos del rol (solo si el rol está activo) */
    public function codigosPermisos(): array
    {
        return $this->permisosCargados ??= DB::table('rol_permiso as rp')
            ->join('permiso as p', 'p.id_permiso', '=', 'rp.id_permiso')
            ->join('rol as r', 'r.id_rol', '=', 'rp.id_rol')
            ->where('rp.id_rol', $this->id_rol)
            ->where('r.activo', 1)
            ->pluck('p.codigo')
            ->all();
    }

    public function tienePermiso(string $codigo): bool
    {
        return in_array($codigo, $this->codigosPermisos(), true);
    }
}
