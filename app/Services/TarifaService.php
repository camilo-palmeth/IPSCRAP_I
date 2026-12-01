<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Models\Tarifa;
use App\Repositories\TarifaRepository;

class TarifaService
{
    public function __construct(private TarifaRepository $tarifas)
    {
    }

    public function listar(?int $idTemporada = null): array
    {
        return $this->tarifas->findAll($idTemporada);
    }

    public function obtener(int $id): array
    {
        return $this->existente($id)->toArray();
    }

    /** La combinación tipo + temporada + personas es única (uq_tarifa) y el precio debe ser mayor que cero. */
    public function crear(array $data): array
    {
        $id = $this->tarifas->create($data);
        return $this->obtener($id);
    }

    public function actualizar(int $id, array $data): array
    {
        $tarifa = $this->existente($id);
        $this->tarifas->update($tarifa, $data);
        return $this->obtener($id);
    }

    public function eliminar(int $id): void
    {
        $tarifa = $this->existente($id);
        $this->tarifas->delete($tarifa);
    }

    private function existente(int $id): Tarifa
    {
        $tarifa = $this->tarifas->findById($id);
        if ($tarifa === null) {
            throw new AppException('La tarifa no existe.', 404);
        }
        return $tarifa;
    }
}
