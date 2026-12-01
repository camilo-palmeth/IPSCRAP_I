<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

/**
 * Pagos y devoluciones de una reserva. Ni los pagos ni las devoluciones se modifican ni se eliminan (triggers).
 * Un pago no puede superar el saldo exigible; una devolución no puede superar lo recibido y debe hacerse
 * dentro de las 48 horas siguientes a la creación de la reserva.
 */
class PagoRepository extends BaseRepository
{
    /** Datos básicos de la reserva y si todavía se admiten devoluciones. */
    public function findReserva(int $idReserva): ?array
    {
        return $this->guard(function () use ($idReserva): ?array {
            $fila = DB::table('reserva as r')
                ->join('estado_reserva as er', 'er.id_estado_reserva', '=', 'r.id_estado_reserva')
                ->join('huesped as h', 'h.id_huesped', '=', 'r.id_huesped')
                ->where('r.id_reserva', $idReserva)
                ->selectRaw(
                    "r.id_reserva, r.fecha_reserva, er.nombre_estado,
                     CONCAT(h.nombres, ' ', h.apellidos) AS huesped,
                     DATE_ADD(r.fecha_reserva, INTERVAL 48 HOUR) AS limite_devolucion,
                     (NOW() <= DATE_ADD(r.fecha_reserva, INTERVAL 48 HOUR)) AS devolucion_vigente"
                )
                ->first();

            return $fila === null ? null : (array) $fila;
        });
    }

    /** Fila de vw_estado_cuenta_reserva (totales, pagado, devuelto y saldo), o null. */
    public function findCuenta(int $idReserva): ?array
    {
        return $this->guard(function () use ($idReserva): ?array {
            $fila = DB::table('vw_estado_cuenta_reserva')->where('id_reserva', $idReserva)->first();
            return $fila === null ? null : (array) $fila;
        });
    }

    /** @return array[] */
    public function findPagos(int $idReserva): array
    {
        return $this->guard(fn () => DB::table('pago as p')
            ->join('metodo_pago as m', 'm.id_metodo_pago', '=', 'p.id_metodo_pago')
            ->join('concepto_pago as c', 'c.id_concepto_pago', '=', 'p.id_concepto_pago')
            ->where('p.id_reserva', $idReserva)
            ->orderByDesc('p.fecha_pago')
            ->orderByDesc('p.id_pago')
            ->get(['p.id_pago', 'p.fecha_pago', 'c.nombre_concepto', 'm.nombre_metodo', 'p.valor', 'p.referencia'])
            ->map(fn ($fila) => (array) $fila)
            ->all());
    }

    /** @return array[] */
    public function findDevoluciones(int $idReserva): array
    {
        return $this->guard(fn () => DB::table('devolucion as d')
            ->join('metodo_pago as m', 'm.id_metodo_pago', '=', 'd.id_metodo_pago')
            ->where('d.id_reserva', $idReserva)
            ->orderByDesc('d.fecha_devolucion')
            ->orderByDesc('d.id_devolucion')
            ->get(['d.id_devolucion', 'd.fecha_devolucion', 'm.nombre_metodo', 'd.valor_devolucion', 'd.motivo'])
            ->map(fn ($fila) => (array) $fila)
            ->all());
    }

    public function registrarPago(int $idReserva, int $idMetodo, int $idConcepto, string $valor, ?string $referencia): void
    {
        $this->guard(fn () => DB::table('pago')->insert([
            'id_reserva' => $idReserva,
            'id_metodo_pago' => $idMetodo,
            'id_concepto_pago' => $idConcepto,
            'valor' => $valor,
            'referencia' => $referencia,
        ]));
    }

    public function registrarDevolucion(int $idReserva, int $idMetodo, string $valor, ?string $motivo): void
    {
        $this->guard(fn () => DB::table('devolucion')->insert([
            'id_reserva' => $idReserva,
            'id_metodo_pago' => $idMetodo,
            'valor_devolucion' => $valor,
            'motivo' => $motivo,
        ]));
    }
}
