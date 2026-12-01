<?php

namespace App\Repositories;

use App\Models\TipoHabitacion;
use Illuminate\Database\Eloquent\Collection;

class TipoHabitacionRepository extends BaseRepository
{
    public function findAll(): Collection
    {
        return $this->guard(fn () => TipoHabitacion::query()->orderBy('id_tipo_habitacion')->get());
    }

    public function findById(int $id): ?TipoHabitacion
    {
        return $this->guard(fn () => TipoHabitacion::query()->find($id));
    }

    /** Inserta y devuelve el id generado. */
    public function create(array $data): int
    {
        return $this->guard(fn () => (int) TipoHabitacion::query()->create($data)->getKey());
    }

    public function update(TipoHabitacion $tipo, array $data): void
    {
        $this->guard(fn () => $tipo->fill($data)->save());
    }

    /** Falla con 409 si hay habitaciones o tarifas que usan el tipo (FK). */
    public function delete(TipoHabitacion $tipo): void
    {
        $this->guard(fn () => $tipo->delete());
    }
}
