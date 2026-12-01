<?php

namespace App\Repositories;

use App\Models\Tarifa;
use Illuminate\Support\Facades\DB;

class TarifaRepository extends BaseRepository
{
    /**
     * Tarifas con el nombre del tipo y de la temporada, opcionalmente de una sola temporada.
     *
     * @return array[]
     */
    public function findAll(?int $idTemporada = null): array
    {
        return $this->guard(function () use ($idTemporada): array {
            $consulta = DB::table('tarifa as ta')
                ->join('tipo_habitacion as th', 'th.id_tipo_habitacion', '=', 'ta.id_tipo_habitacion')
                ->join('temporada as te', 'te.id_temporada', '=', 'ta.id_temporada')
                ->select(
                    'ta.id_tarifa', 'ta.id_temporada', 'te.nombre_temporada', 'th.tipo_habitacion',
                    'ta.cantidad_personas', 'ta.precio_noche'
                );

            if ($idTemporada !== null) {
                $consulta->where('ta.id_temporada', $idTemporada);
            }

            return $consulta
                ->orderBy('te.fecha_inicio')
                ->orderBy('th.id_tipo_habitacion')
                ->orderBy('ta.cantidad_personas')
                ->get()
                ->map(fn ($fila) => (array) $fila)
                ->all();
        });
    }

    public function findById(int $id): ?Tarifa
    {
        return $this->guard(fn () => Tarifa::query()->find($id));
    }

    /** Inserta y devuelve el id generado. */
    public function create(array $data): int
    {
        return $this->guard(fn () => (int) Tarifa::query()->create($data)->getKey());
    }

    public function update(Tarifa $tarifa, array $data): void
    {
        $this->guard(fn () => $tarifa->fill($data)->save());
    }

    public function delete(Tarifa $tarifa): void
    {
        $this->guard(fn () => $tarifa->delete());
    }
}
