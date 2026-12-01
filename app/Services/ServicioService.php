<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Models\Servicio;
use App\Repositories\ServicioRepository;

class ServicioService
{
    public function __construct(private ServicioRepository $servicios)
    {
    }

    public function listar(): array
    {
        return $this->servicios->findAll()->toArray();
    }

    public function obtener(int $id): array
    {
        return $this->existente($id)->toArray();
    }

    public function crear(array $data): array
    {
        $id = $this->servicios->create($data);
        return $this->obtener($id);
    }

    public function actualizar(int $id, array $data): array
    {
        $servicio = $this->existente($id);
        $this->servicios->update($servicio, $data);
        return $this->obtener($id);
    }

    public function eliminar(int $id): void
    {
        $servicio = $this->existente($id);
        $this->servicios->delete($servicio); // MySQL rechaza (409) si hay tarifas o consumos que lo usan.
    }

    private function existente(int $id): Servicio
    {
        $servicio = $this->servicios->findById($id);
        if ($servicio === null) {
            throw new AppException('El servicio no existe.', 404);
        }
        return $servicio;
    }
}
