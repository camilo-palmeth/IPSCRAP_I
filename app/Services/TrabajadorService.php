<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Models\Trabajador;
use App\Repositories\TrabajadorRepository;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;

class TrabajadorService
{
    public function __construct(private TrabajadorRepository $trabajadores)
    {
    }

    public function listar(): array
    {
        return $this->trabajadores->findAll();
    }

    public function rolesAsignables(): array
    {
        return $this->trabajadores->findRolesAsignables();
    }

    public function obtener(int $id): array
    {
        return $this->existente($id)->toArray(); // password_hash está oculto en el modelo.
    }

    /** $data trae 'password' en texto plano: aquí se convierte en hash. */
    public function crear(array $data): array
    {
        $this->validarRol((int) $data['id_rol']);
        $id = $this->trabajadores->create($this->preparar($data));

        return $this->obtener($id);
    }

    public function actualizar(int $id, array $data): array
    {
        $trabajador = $this->existente($id);
        $rol = $this->validarRol((int) $data['id_rol']);

        // Siempre debe quedar al menos un administrador activo.
        $seguiraAdminActivo = $rol['codigo'] === 'ADMIN' && (bool) ($data['activo'] ?? false);
        if (!$seguiraAdminActivo && $this->trabajadores->contarAdminsActivosExcluyendo($id) === 0) {
            throw new AppException('Debe quedar al menos un administrador activo.', 409);
        }

        $this->trabajadores->update($trabajador, $this->preparar($data));

        return $this->obtener($id);
    }

    /** Convierte la contraseña en hash; si viene vacía en una edición, no se modifica. */
    private function preparar(array $data): array
    {
        $data = Arr::only($data, [
            'id_rol', 'nombre_usuario', 'nombres', 'apellidos', 'correo', 'activo', 'password',
        ]);

        $password = $data['password'] ?? null;
        unset($data['password']);

        if ($password !== null && $password !== '') {
            $data['password_hash'] = Hash::make($password);
        }

        return $data;
    }

    /** @return array{id_rol:int,codigo:string,nombre_rol:string} */
    private function validarRol(int $idRol): array
    {
        foreach ($this->trabajadores->findRolesAsignables() as $rol) {
            if ($rol['id_rol'] === $idRol) {
                return $rol;
            }
        }

        $mensaje = 'El rol seleccionado no existe, está inactivo o no se puede asignar a un trabajador.';
        throw new AppException($mensaje, 422, ['id_rol' => [$mensaje]]);
    }

    private function existente(int $id): Trabajador
    {
        $trabajador = $this->trabajadores->findById($id);
        if ($trabajador === null) {
            throw new AppException('El trabajador no existe.', 404);
        }
        return $trabajador;
    }
}
