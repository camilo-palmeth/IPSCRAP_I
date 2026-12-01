<?php

namespace App\Repositories;

use App\Models\Servicio;
use Illuminate\Database\Eloquent\Collection;

class ServicioRepository extends BaseRepository
{
    public function findAll(): Collection
    {
        return $this->guard(fn () => Servicio::query()->orderBy('nombre_servicio')->get());
    }

    public function findById(int $id): ?Servicio
    {
        return $this->guard(fn () => Servicio::query()->find($id));
    }

    /** Inserta y devuelve el id generado. */
    public function create(array $data): int
    {
        return $this->guard(fn () => (int) Servicio::query()->create($data)->getKey());
    }

    public function update(Servicio $servicio, array $data): void
    {
        $this->guard(fn () => $servicio->fill($data)->save());
    }

    /** Falla con 409 si el servicio tiene tarifas o consumos registrados (FK). */
    public function delete(Servicio $servicio): void
    {
        $this->guard(fn () => $servicio->delete());
    }
}
