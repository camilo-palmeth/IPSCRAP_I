<?php

namespace App\Repositories;

use App\Models\Habitacion;
use Illuminate\Support\Facades\DB;

class HabitacionRepository extends BaseRepository
{
    /** Columnas de la vista vw_habitaciones (habitación con su tipo y estado). */
    private const COLUMNAS_VISTA = [
        'id_habitacion', 'numero_habitacion', 'torre', 'piso', 'tipo_habitacion',
        'capacidad_min', 'capacidad_max', 'estado_habitacion',
    ];

    /** @return array[] filas de vw_habitaciones */
    public function findAll(): array
    {
        return $this->guard(function (): array {
            return DB::table('vw_habitaciones')
                ->select(self::COLUMNAS_VISTA)
                ->orderBy('numero_habitacion')
                ->get()
                ->map(fn ($fila) => (array) $fila)
                ->all();
        });
    }

    /** Fila de vw_habitaciones (con nombres de tipo y estado), o null. */
    public function findDetalleById(int $id): ?array
    {
        return $this->guard(function () use ($id): ?array {
            $fila = DB::table('vw_habitaciones')
                ->select(self::COLUMNAS_VISTA)
                ->where('id_habitacion', $id)
                ->first();
            return $fila === null ? null : (array) $fila;
        });
    }

    /** Registro de la tabla habitacion como modelo, o null. */
    public function findById(int $id): ?Habitacion
    {
        return $this->guard(fn () => Habitacion::query()->find($id));
    }

    /**
     * Habitaciones libres para un rango de fechas. Replica el criterio de
     * sp_validar_detalle_reserva: no 'Fuera de servicio' y sin cruce con reservas no canceladas
     * (entrada_existente < salida AND salida_existente > entrada).
     *
     * @return array[]
     */
    public function findAvailable(string $entrada, string $salida, ?int $personas): array
    {
        return $this->guard(function () use ($entrada, $salida, $personas): array {
            $sql = "SELECT v.id_habitacion, v.numero_habitacion, v.torre, v.piso, v.tipo_habitacion,
                           v.capacidad_min, v.capacidad_max, v.estado_habitacion
                      FROM vw_habitaciones v
                     WHERE v.estado_habitacion <> 'Fuera de servicio'
                       AND NOT EXISTS (
                            SELECT 1
                              FROM detalle_reserva d
                             INNER JOIN reserva r ON r.id_reserva = d.id_reserva
                             INNER JOIN estado_reserva er ON er.id_estado_reserva = r.id_estado_reserva
                             WHERE d.id_habitacion = v.id_habitacion
                               AND er.nombre_estado <> 'Cancelada'
                               AND r.fecha_entrada < :salida
                               AND r.fecha_salida > :entrada
                       )";
            $params = ['salida' => $salida, 'entrada' => $entrada];

            if ($personas !== null) {
                $sql .= ' AND :personas_min >= v.capacidad_min AND :personas_max <= v.capacidad_max';
                $params['personas_min'] = $personas;
                $params['personas_max'] = $personas;
            }

            $filas = DB::select($sql . ' ORDER BY v.numero_habitacion', $params);
            return array_map(fn ($fila) => (array) $fila, $filas);
        });
    }

    /**
     * Inserta y devuelve el id generado. El estado se fija aparte porque no es asignable en masa.
     */
    public function create(array $data, int $idEstado): int
    {
        return $this->guard(function () use ($data, $idEstado): int {
            $habitacion = new Habitacion($data);
            $habitacion->id_estado_habitacion = $idEstado;
            $habitacion->save();
            return (int) $habitacion->getKey();
        });
    }

    /** Actualiza tipo, torre, piso y número. El estado se cambia con updateEstado. */
    public function update(Habitacion $habitacion, array $data): void
    {
        $this->guard(fn () => $habitacion->fill($data)->save());
    }

    /** Falla con 409 si la habitación tiene reservas asociadas (FK). */
    public function delete(Habitacion $habitacion): void
    {
        $this->guard(fn () => $habitacion->delete());
    }

    /** Cambia el estado mediante el procedimiento almacenado (no con UPDATE directo). */
    public function updateEstado(int $idHabitacion, string $estado): void
    {
        $this->guard(fn () => DB::statement(
            'CALL sp_actualizar_estado_habitacion(?, ?)',
            [$idHabitacion, $estado]
        ));
    }
}
