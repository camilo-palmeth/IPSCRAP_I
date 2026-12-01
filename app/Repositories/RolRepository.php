<?php

namespace App\Repositories;

use App\Models\Rol;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class RolRepository extends BaseRepository
{
    /** Roles con la cantidad de permisos asignados (permisos_count). */
    public function findAll(): Collection
    {
        return $this->guard(fn () => Rol::query()
            ->withCount('permisos')
            ->orderByDesc('nivel_acceso')
            ->orderBy('id_rol')
            ->get());
    }

    public function findById(int $id): ?Rol
    {
        return $this->guard(fn () => Rol::query()->find($id));
    }

    /** @return int[] ids de los permisos asignados al rol */
    public function idsPermisos(int $idRol): array
    {
        return $this->guard(fn () => DB::table('rol_permiso')
            ->where('id_rol', $idRol)
            ->pluck('id_permiso')
            ->map(fn ($id) => (int) $id)
            ->all());
    }

    /** Trabajadores y cuentas de huésped que tienen este rol. */
    public function contarUsuarios(int $idRol): int
    {
        return $this->guard(fn () => (int) DB::table('trabajador')->where('id_rol', $idRol)->count()
            + (int) DB::table('usuario_huesped')->where('id_rol', $idRol)->count());
    }

    /** Inserta el rol y sus permisos en una sola transacción; devuelve el id generado. */
    public function create(array $data, array $permisos): int
    {
        return $this->guard(fn () => DB::transaction(function () use ($data, $permisos): int {
            $id = (int) Rol::query()->create($data)->getKey();
            $this->sincronizarPermisos($id, $permisos);
            return $id;
        }));
    }

    /** Actualiza el rol y reemplaza sus permisos en una sola transacción. */
    public function update(Rol $rol, array $data, array $permisos): void
    {
        $this->guard(fn () => DB::transaction(function () use ($rol, $data, $permisos): void {
            $rol->fill($data)->save();
            $this->sincronizarPermisos((int) $rol->getKey(), $permisos);
        }));
    }

    private function sincronizarPermisos(int $idRol, array $permisos): void
    {
        DB::table('rol_permiso')->where('id_rol', $idRol)->delete();

        if ($permisos !== []) {
            DB::table('rol_permiso')->insert(array_map(
                fn (int $idPermiso) => ['id_rol' => $idRol, 'id_permiso' => $idPermiso],
                $permisos
            ));
        }
    }
}
