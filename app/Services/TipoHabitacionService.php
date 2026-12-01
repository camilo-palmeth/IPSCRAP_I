<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Models\TipoHabitacion;
use App\Repositories\TipoHabitacionRepository;

class TipoHabitacionService
{
    public function __construct(private TipoHabitacionRepository $tipos)
    {
    }

    public function listar(): array
    {
        return $this->tipos->findAll()->toArray();
    }

    public function obtener(int $id): array
    {
        return $this->existente($id)->toArray();
    }

    /** Los datos llegan ya validados en formato; la relación capacidad_min/max la valida el CHECK de MySQL. */
    public function crear(array $data): array
    {
        $id = $this->tipos->create($data);
        return $this->obtener($id);
    }

    public function actualizar(int $id, array $data): array
    {
        $tipo = $this->existente($id);
        $this->tipos->update($tipo, $data);
        return $this->obtener($id);
    }

    public function eliminar(int $id): void
    {
        $tipo = $this->existente($id);
        $this->tipos->delete($tipo); // MySQL rechaza (409) si hay habitaciones o tarifas que lo usan.
    }

    private function existente(int $id): TipoHabitacion
    {
        $tipo = $this->tipos->findById($id);
        if ($tipo === null) {
            throw new AppException('El tipo de habitación no existe.', 404);
        }
        return $tipo;
    }
}
