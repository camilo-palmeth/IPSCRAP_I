<?php

namespace App\Repositories;

use App\Models\TarifaServicio;
use Illuminate\Support\Facades\DB;

class TarifaServicioRepository extends BaseRepository
{
    /**
     * Tarifas con el nombre del servicio y de la temporada, opcionalmente de una sola temporada.
     *
     * @return array[]
     */
    public function findAll(?int $idTemporada = null): array
    {
        return $this->guard(function () use ($idTemporada): array {
            $consulta = DB::table('tarifa_servicio as ts')
                ->join('servicio as s', 's.id_servicio', '=', 'ts.id_servicio')
                ->join('temporada as te', 'te.id_temporada', '=', 'ts.id_temporada')
                ->select(
                    'ts.id_tarifa_servicio', 'ts.id_temporada', 'te.nombre_temporada',
                    's.nombre_servicio', 'ts.precio_servicio'
                );

            if ($idTemporada !== null) {
                $consulta->where('ts.id_temporada', $idTemporada);
            }

            return $consulta
                ->orderBy('te.fecha_inicio')
                ->orderBy('s.nombre_servicio')
                ->get()
                ->map(fn ($fila) => (array) $fila)
                ->all();
        });
    }

    public function findById(int $id): ?TarifaServicio
    {
        return $this->guard(fn () => TarifaServicio::query()->find($id));
    }

    /** Inserta y devuelve el id generado. */
    public function create(array $data): int
    {
        return $this->guard(fn () => (int) TarifaServicio::query()->create($data)->getKey());
    }

    public function update(TarifaServicio $tarifa, array $data): void
    {
        $this->guard(fn () => $tarifa->fill($data)->save());
    }

    public function delete(TarifaServicio $tarifa): void
    {
        $this->guard(fn () => $tarifa->delete());
    }
}
