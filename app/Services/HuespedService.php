<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Models\Huesped;
use App\Repositories\HuespedRepository;
use Illuminate\Support\Facades\Hash;

class HuespedService
{
    /** Tipos de documento que se pueden elegir. 'ANON' lo reserva la base de datos para datos anonimizados. */
    public const TIPOS_DOCUMENTO = [
        'CC' => 'Cédula de ciudadanía',
        'CE' => 'Cédula de extranjería',
        'TI' => 'Tarjeta de identidad',
        'PA' => 'Pasaporte',
        'OTRO' => 'Otro documento',
    ];

    public function __construct(private HuespedRepository $huespedes)
    {
    }

    public function listar(?string $texto = null): array
    {
        return $this->huespedes->buscar($texto);
    }

    public function obtener(int $id): array
    {
        return $this->existente($id)->toArray();
    }

    public function crear(array $data): array
    {
        $id = $this->huespedes->create($data);
        return $this->obtener($id);
    }

    public function actualizar(int $id, array $data): array
    {
        $huesped = $this->editable($id);
        $this->huespedes->update($huesped, $data);
        return $this->obtener($id);
    }

    /** @return array{huesped: array, cuenta: ?array} la cuenta no incluye el hash de la contraseña */
    public function obtenerCuenta(int $idHuesped): array
    {
        $huesped = $this->editable($idHuesped);
        $cuenta = $this->huespedes->findCuenta($idHuesped);

        return [
            'huesped' => $huesped->toArray(),
            'cuenta' => $cuenta?->toArray(),
        ];
    }

    /**
     * Crea la cuenta del huésped (rol CLIENTE) o actualiza la que tiene.
     * $data trae 'password' en texto plano: aquí se convierte en hash; vacía en una edición = no cambia.
     */
    public function guardarCuenta(int $idHuesped, array $data): void
    {
        $this->editable($idHuesped);
        $cuenta = $this->huespedes->findCuenta($idHuesped);

        $password = $data['password'] ?? null;
        $tienePassword = $password !== null && $password !== '';
        $activo = (bool) ($data['activo'] ?? true);

        if ($cuenta === null) {
            if (!$tienePassword) {
                $mensaje = 'Para crear la cuenta debes indicar una contraseña.';
                throw new AppException($mensaje, 422, ['password' => [$mensaje]]);
            }

            $idRol = $this->huespedes->idRolCliente();
            if ($idRol === null) {
                throw new AppException('No existe un rol CLIENTE activo para asignar a la cuenta.', 409);
            }

            $this->huespedes->createCuenta([
                'id_huesped' => $idHuesped,
                'id_rol' => $idRol,
                'nombre_usuario' => $data['nombre_usuario'],
                'password_hash' => Hash::make($password),
                'activo' => $activo,
            ]);
            return;
        }

        $cambios = ['nombre_usuario' => $data['nombre_usuario'], 'activo' => $activo];
        if ($tienePassword) {
            $cambios['password_hash'] = Hash::make($password);
        }
        $this->huespedes->updateCuenta($cuenta, $cambios);
    }

    /** Huésped existente y con datos vigentes: los anonimizados no se pueden modificar. */
    private function editable(int $id): Huesped
    {
        $huesped = $this->existente($id);
        if ($huesped->tipo_documento === 'ANON') {
            throw new AppException('Los datos de este huésped fueron anonimizados y no se pueden modificar.', 409);
        }
        return $huesped;
    }

    private function existente(int $id): Huesped
    {
        $huesped = $this->huespedes->findById($id);
        if ($huesped === null) {
            throw new AppException('El huésped no existe.', 404);
        }
        return $huesped;
    }
}
