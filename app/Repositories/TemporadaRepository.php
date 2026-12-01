<?php

namespace App\Repositories;

use App\Models\Temporada;
use Illuminate\Database\Eloquent\Collection;

class TemporadaRepository extends BaseRepository
{
    /** Temporadas por fecha, con la cantidad de tarifas de cada una (tarifas_count). */
    public function findAll(): Collection
    {
        return $this->guard(fn () => Temporada::query()
            ->withCount('tarifas')
            ->orderBy('fecha_inicio')
            ->get());
    }

    public function findById(int $id): ?Temporada
    {
        return $this->guard(fn () => Temporada::query()->find($id));
    }

    /** Inserta y devuelve el id generado. El trigger rechaza fechas que se crucen con otra temporada. */
    public function create(array $data): int
    {
        return $this->guard(fn () => (int) Temporada::query()->create($data)->getKey());
    }

    public function update(Temporada $temporada, array $data): void
    {
        $this->guard(fn () => $temporada->fill($data)->save());
    }

    /** Falla con 409 si hay tarifas u otros registros que usan la temporada (FK). */
    public function delete(Temporada $temporada): void
    {
        $this->guard(fn () => $temporada->delete());
    }
}
