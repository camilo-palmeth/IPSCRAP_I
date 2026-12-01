<?php

namespace App\Repositories;

use App\Models\MetodoPago;
use Illuminate\Database\Eloquent\Collection;

class MetodoPagoRepository extends BaseRepository
{
    public function findAll(): Collection
    {
        return $this->guard(fn () => MetodoPago::query()->orderBy('id_metodo_pago')->get());
    }

    public function findById(int $id): ?MetodoPago
    {
        return $this->guard(fn () => MetodoPago::query()->find($id));
    }

    /** Inserta y devuelve el id generado. */
    public function create(array $data): int
    {
        return $this->guard(fn () => (int) MetodoPago::query()->create($data)->getKey());
    }

    public function update(MetodoPago $metodo, array $data): void
    {
        $this->guard(fn () => $metodo->fill($data)->save());
    }

    /** Falla con 409 si hay pagos o devoluciones que usan el método (FK). */
    public function delete(MetodoPago $metodo): void
    {
        $this->guard(fn () => $metodo->delete());
    }
}
