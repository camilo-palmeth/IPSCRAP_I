<?php

namespace App\Repositories;

use App\Models\ConceptoPago;
use Illuminate\Database\Eloquent\Collection;

class ConceptoPagoRepository extends BaseRepository
{
    public function findAll(): Collection
    {
        return $this->guard(fn () => ConceptoPago::query()->orderBy('id_concepto_pago')->get());
    }

    public function findById(int $id): ?ConceptoPago
    {
        return $this->guard(fn () => ConceptoPago::query()->find($id));
    }

    /** Inserta y devuelve el id generado. */
    public function create(array $data): int
    {
        return $this->guard(fn () => (int) ConceptoPago::query()->create($data)->getKey());
    }

    public function update(ConceptoPago $concepto, array $data): void
    {
        $this->guard(fn () => $concepto->fill($data)->save());
    }

    /** Falla con 409 si hay pagos que usan el concepto (FK). */
    public function delete(ConceptoPago $concepto): void
    {
        $this->guard(fn () => $concepto->delete());
    }
}
