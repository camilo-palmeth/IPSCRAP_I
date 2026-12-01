<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Models\Temporada;
use App\Repositories\TemporadaRepository;

class TemporadaService
{
    public function __construct(private TemporadaRepository $temporadas)
    {
    }

    public function listar(): array
    {
        return $this->temporadas->findAll()->toArray();
    }

    public function obtener(int $id): array
    {
        return $this->existente($id)->toArray();
    }

    /** El cruce de fechas con otras temporadas lo rechaza el trigger de MySQL (mensaje 422). */
    public function crear(array $data): array
    {
        $id = $this->temporadas->create($data);
        return $this->obtener($id);
    }

    public function actualizar(int $id, array $data): array
    {
        $temporada = $this->existente($id);
        $this->temporadas->update($temporada, $data);
        return $this->obtener($id);
    }

    public function eliminar(int $id): void
    {
        $temporada = $this->existente($id);
        $this->temporadas->delete($temporada); // MySQL rechaza (409) si hay tarifas que la usan.
    }

    private function existente(int $id): Temporada
    {
        $temporada = $this->temporadas->findById($id);
        if ($temporada === null) {
            throw new AppException('La temporada no existe.', 404);
        }
        return $temporada;
    }
}
