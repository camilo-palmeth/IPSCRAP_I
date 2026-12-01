<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Models\Rol;
use App\Repositories\PermisoRepository;
use App\Repositories\RolRepository;
use Illuminate\Support\Arr;

class RolService
{
    /** Roles que usan los triggers y procedimientos de la base de datos: no se desactivan. */
    public const ROLES_BASE = ['ADMIN', 'RECEP', 'CLIENTE', 'APP_WEB'];

    /** Si el ADMIN lo perdiera, nadie podría volver a administrar roles. */
    private const PERMISO_CRITICO_ADMIN = 'ROL_GESTIONAR';

    public function __construct(
        private RolRepository $roles,
        private PermisoRepository $permisos
    ) {
    }

    public function listar(): array
    {
        return $this->roles->findAll()->toArray();
    }

    public function listarPermisos(): array
    {
        return $this->permisos->findAll()->toArray();
    }

    /** Rol con la lista de ids de sus permisos ('permisos') y si es un rol base ('es_base'). */
    public function obtener(int $id): array
    {
        $rol = $this->existente($id);

        return $rol->toArray() + [
            'permisos' => $this->roles->idsPermisos($id),
            'es_base' => $this->esBase($rol),
        ];
    }

    /** codigo y tipo_actor solo se definen aquí: los triggers de la BD dependen de ellos. */
    public function crear(array $data, array $permisos): array
    {
        $ids = $this->validarPermisos($permisos, $data['codigo'] ?? null);
        $id = $this->roles->create($data, $ids);

        return $this->obtener($id);
    }

    public function actualizar(int $id, array $data, array $permisos): array
    {
        $rol = $this->existente($id);
        $data = Arr::only($data, ['nombre_rol', 'nivel_acceso', 'descripcion', 'activo']);
        $activo = (bool) ($data['activo'] ?? true);

        if ($this->esBase($rol)) {
            $data['activo'] = true;
        } elseif (!$activo && $rol->activo && $this->roles->contarUsuarios($id) > 0) {
            throw new AppException(
                'No se puede desactivar el rol: hay trabajadores o cuentas que lo tienen asignado.',
                409
            );
        }

        $ids = $this->validarPermisos($permisos, $rol->codigo);
        $this->roles->update($rol, $data, $ids);

        return $this->obtener($id);
    }

    /** @return int[] ids únicos y verificados */
    private function validarPermisos(array $permisos, ?string $codigoRol): array
    {
        $ids = array_values(array_unique(array_map('intval', $permisos)));
        $catalogo = $this->permisos->findAll()->pluck('codigo', 'id_permiso');

        foreach ($ids as $idPermiso) {
            if (!$catalogo->has($idPermiso)) {
                throw new AppException(
                    'Alguno de los permisos seleccionados no existe.',
                    422,
                    ['permisos' => ['Alguno de los permisos seleccionados no existe.']]
                );
            }
        }

        $idCritico = $catalogo->search(self::PERMISO_CRITICO_ADMIN);
        if ($codigoRol === 'ADMIN' && $idCritico !== false && !in_array($idCritico, $ids, true)) {
            throw new AppException(
                'El rol ADMIN debe conservar el permiso ' . self::PERMISO_CRITICO_ADMIN . '.',
                409
            );
        }

        return $ids;
    }

    private function esBase(Rol $rol): bool
    {
        return in_array($rol->codigo, self::ROLES_BASE, true);
    }

    private function existente(int $id): Rol
    {
        $rol = $this->roles->findById($id);
        if ($rol === null) {
            throw new AppException('El rol no existe.', 404);
        }
        return $rol;
    }
}
