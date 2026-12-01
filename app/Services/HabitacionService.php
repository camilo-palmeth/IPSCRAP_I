<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Repositories\EstadoHabitacionRepository;
use App\Repositories\HabitacionRepository;
use App\Repositories\TipoHabitacionRepository;

class HabitacionService
{
    public function __construct(
        private HabitacionRepository $habitaciones,
        private TipoHabitacionRepository $tipos,
        private EstadoHabitacionRepository $estados
    ) {
    }

    public function listar(): array
    {
        return $this->habitaciones->findAll();
    }

    public function obtener(int $id): array
    {
        $fila = $this->habitaciones->findDetalleById($id);
        if ($fila === null) {
            throw new AppException('La habitación no existe.', 404);
        }
        return $fila;
    }

    /** Registro de la tabla habitacion (con id_tipo_habitacion), para rellenar el formulario de edición. */
    public function obtenerRegistro(int $id): array
    {
        $habitacion = $this->habitaciones->findById($id);
        if ($habitacion === null) {
            throw new AppException('La habitación no existe.', 404);
        }
        return $habitacion->toArray();
    }

    /** Habitaciones libres entre dos fechas (ya validadas); personas es opcional. */
    public function disponibles(string $entrada, string $salida, ?int $personas): array
    {
        return $this->habitaciones->findAvailable($entrada, $salida, $personas);
    }

    /**
     * Los rangos de torre, piso y número los valida el CHECK de MySQL.
     * Aquí se comprueba que el tipo y el estado existan.
     */
    public function crear(array $data): array
    {
        $errores = [];
        if ($this->tipos->findById((int) $data['id_tipo_habitacion']) === null) {
            $errores['id_tipo_habitacion'] = ['El tipo de habitación no existe.'];
        }
        if ($this->estados->findById((int) $data['id_estado_habitacion']) === null) {
            $errores['id_estado_habitacion'] = ['El estado de habitación no existe.'];
        }
        if ($errores !== []) {
            throw new AppException('Los datos enviados no son válidos.', 422, $errores);
        }

        $idEstado = (int) $data['id_estado_habitacion'];
        unset($data['id_estado_habitacion']);

        $id = $this->habitaciones->create($data, $idEstado);
        return $this->obtener($id);
    }

    /** El estado no se edita aquí: se conserva el actual (ver cambiarEstado). */
    public function actualizar(int $id, array $data): array
    {
        $habitacion = $this->habitaciones->findById($id);
        if ($habitacion === null) {
            throw new AppException('La habitación no existe.', 404);
        }
        if ($this->tipos->findById((int) $data['id_tipo_habitacion']) === null) {
            throw new AppException('Los datos enviados no son válidos.', 422, [
                'id_tipo_habitacion' => ['El tipo de habitación no existe.'],
            ]);
        }

        $this->habitaciones->update($habitacion, $data);
        return $this->obtener($id);
    }

    public function eliminar(int $id): void
    {
        $habitacion = $this->habitaciones->findById($id);
        if ($habitacion === null) {
            throw new AppException('La habitación no existe.', 404);
        }
        $this->habitaciones->delete($habitacion); // MySQL rechaza (409) si tiene reservas asociadas.
    }

    /** El procedimiento valida que el nombre del estado sea uno de los permitidos. */
    public function cambiarEstado(int $id, string $estado): array
    {
        if ($this->habitaciones->findById($id) === null) {
            throw new AppException('La habitación no existe.', 404);
        }
        $this->habitaciones->updateEstado($id, $estado);
        return $this->obtener($id);
    }
}
