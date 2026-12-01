<?php

namespace App\Repositories;

use App\Models\EstadoHabitacion;
use Illuminate\Database\Eloquent\Collection;

/** Solo lectura: los estados los define la base de datos y los usa sp_actualizar_estado_habitacion. */
class EstadoHabitacionRepository extends BaseRepository
{
    public function findAll(): Collection
    {
        return $this->guard(fn () => EstadoHabitacion::query()->orderBy('id_estado_habitacion')->get());
    }

    public function findById(int $id): ?EstadoHabitacion
    {
        return $this->guard(fn () => EstadoHabitacion::query()->find($id));
    }
}
