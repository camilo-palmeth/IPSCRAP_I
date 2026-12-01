<?php

namespace App\Repositories;

use App\Models\Trabajador;
use Illuminate\Support\Facades\DB;

class TrabajadorRepository extends BaseRepository
{
    /** @return array[] trabajadores con el nombre de su rol (sin el hash de la contraseña) */
    public function findAll(): array
    {
        return $this->guard(fn () => DB::table('trabajador as t')
            ->join('rol as r', 'r.id_rol', '=', 't.id_rol')
            ->select(
                't.id_trabajador', 't.nombre_usuario', 't.nombres', 't.apellidos',
                't.correo', 't.activo', 'r.nombre_rol'
            )
            ->orderBy('t.apellidos')
            ->orderBy('t.nombres')
            ->get()
            ->map(fn ($fila) => (array) $fila)
            ->all());
    }

    public function findById(int $id): ?Trabajador
    {
        return $this->guard(fn () => Trabajador::query()->find($id));
    }

    /**
     * Roles que un trabajador puede tener: ADMIN o RECEP y activos.
     * Es el mismo criterio de los triggers trg_trabajador_rol_bi / _bu.
     *
     * @return array[] con id_rol, codigo, nombre_rol
     */
    public function findRolesAsignables(): array
    {
        return $this->guard(fn () => DB::table('rol')
            ->whereIn('codigo', ['ADMIN', 'RECEP'])
            ->where('activo', 1)
            ->where('tipo_actor', 'INTERNO')
            ->orderByDesc('nivel_acceso')
            ->get(['id_rol', 'codigo', 'nombre_rol'])
            ->map(fn ($fila) => [
                'id_rol' => (int) $fila->id_rol,
                'codigo' => $fila->codigo,
                'nombre_rol' => $fila->nombre_rol,
            ])
            ->all());
    }

    /** Administradores activos distintos del trabajador indicado. */
    public function contarAdminsActivosExcluyendo(int $idTrabajador): int
    {
        return $this->guard(fn () => (int) DB::table('trabajador as t')
            ->join('rol as r', 'r.id_rol', '=', 't.id_rol')
            ->where('r.codigo', 'ADMIN')
            ->where('t.activo', 1)
            ->where('t.id_trabajador', '<>', $idTrabajador)
            ->count());
    }

    /** Inserta y devuelve el id generado. */
    public function create(array $data): int
    {
        return $this->guard(fn () => (int) Trabajador::query()->create($data)->getKey());
    }

    public function update(Trabajador $trabajador, array $data): void
    {
        $this->guard(fn () => $trabajador->fill($data)->save());
    }
}
