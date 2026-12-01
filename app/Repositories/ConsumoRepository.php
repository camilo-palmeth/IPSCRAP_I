<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

/**
 * Consumos de servicios de una reserva. Se registran con sp_agregar_servicio_reserva; el trigger de
 * consumo_servicio valida la reserva, el servicio activo y la tarifa vigente, y fija el precio unitario.
 */
class ConsumoRepository extends BaseRepository
{
    /** Datos básicos de la reserva (id, fechas, estado, huésped), o null. */
    public function findReserva(int $idReserva): ?array
    {
        return $this->guard(function () use ($idReserva): ?array {
            $fila = DB::table('reserva as r')
                ->join('estado_reserva as er', 'er.id_estado_reserva', '=', 'r.id_estado_reserva')
                ->join('huesped as h', 'h.id_huesped', '=', 'r.id_huesped')
                ->where('r.id_reserva', $idReserva)
                ->selectRaw(
                    "r.id_reserva, r.fecha_entrada, r.fecha_salida, er.nombre_estado,
                     CONCAT(h.nombres, ' ', h.apellidos) AS huesped"
                )
                ->first();

            return $fila === null ? null : (array) $fila;
        });
    }

    /** @return array[] consumos de la reserva, el más reciente primero */
    public function findByReserva(int $idReserva): array
    {
        return $this->guard(fn () => DB::table('consumo_servicio as c')
            ->join('servicio as s', 's.id_servicio', '=', 'c.id_servicio')
            ->where('c.id_reserva', $idReserva)
            ->orderByDesc('c.fecha_consumo')
            ->orderByDesc('c.id_consumo')
            ->get([
                'c.id_consumo', 's.nombre_servicio', 'c.cantidad', 'c.precio_unitario',
                'c.subtotal', 'c.fecha_consumo',
            ])
            ->map(fn ($fila) => (array) $fila)
            ->all());
    }

    /**
     * Servicios que se pueden cargar hoy: activos y con tarifa en la temporada vigente
     * (misma regla que el trigger, con la fecha del servidor de MySQL).
     *
     * @return array[] con id_servicio, nombre_servicio, precio_servicio
     */
    public function serviciosConTarifaVigente(): array
    {
        return $this->guard(fn () => DB::table('servicio as s')
            ->join('tarifa_servicio as ts', 'ts.id_servicio', '=', 's.id_servicio')
            ->join('temporada as te', 'te.id_temporada', '=', 'ts.id_temporada')
            ->where('s.estado', 1)
            ->whereRaw('CURDATE() BETWEEN te.fecha_inicio AND te.fecha_fin')
            ->orderBy('s.nombre_servicio')
            ->get(['s.id_servicio', 's.nombre_servicio', 'ts.precio_servicio'])
            ->map(fn ($fila) => (array) $fila)
            ->all());
    }

    public function agregar(int $idReserva, int $idServicio, int $cantidad): void
    {
        $this->guard(fn () => DB::statement(
            'CALL sp_agregar_servicio_reserva(?, ?, ?)',
            [$idReserva, $idServicio, $cantidad]
        ));
    }

    /** @return int filas eliminadas (0 si el consumo no es de la reserva). Falla con 422 si ya está facturada. */
    public function eliminar(int $idReserva, int $idConsumo): int
    {
        return $this->guard(fn () => DB::table('consumo_servicio')
            ->where('id_reserva', $idReserva)
            ->where('id_consumo', $idConsumo)
            ->delete());
    }
}
