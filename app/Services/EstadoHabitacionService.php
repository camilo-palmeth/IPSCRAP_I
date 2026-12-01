<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Repositories\EstadoHabitacionRepository;

class EstadoHabitacionService
{
    public function __construct(private EstadoHabitacionRepository $estados)
    {
    }

    public function listar(): array
    {
        return $this->estados->findAll()->toArray();
    }

    public function obtener(int $id): array
    {
        $estado = $this->estados->findById($id);
        if ($estado === null) {
            throw new AppException('El estado de habitación no existe.', 404);
        }
        return $estado->toArray();
    }
}
