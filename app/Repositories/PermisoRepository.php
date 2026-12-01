<?php

namespace App\Repositories;

use App\Models\Permiso;
use Illuminate\Database\Eloquent\Collection;

/** Solo lectura: los permisos los define la base de datos. */
class PermisoRepository extends BaseRepository
{
    public function findAll(): Collection
    {
        return $this->guard(fn () => Permiso::query()->orderBy('id_permiso')->get());
    }
}
