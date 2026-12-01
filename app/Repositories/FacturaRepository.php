<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

/**
 * Facturas. Una factura ni su detalle se modifican ni se eliminan (triggers): solo se anula o se registra su entrega.
 * Se genera con sp_generar_factura, que valida el Check-out y el saldo en cero, y copia cliente y detalle.
 */
class FacturaRepository extends BaseRepository
{
    /** @return array[] */
    public function findAll(?string $estado = null): array
    {
        return $this->guard(fn () => DB::table('factura')
            ->when($estado !== null, fn ($consulta) => $consulta->where('estado_factura', $estado))
            ->orderByDesc('fecha_emision')
            ->orderByDesc('id_factura')
            ->get([
                'id_factura', 'numero_factura', 'fecha_emision', 'id_reserva',
                'nombre_cliente', 'total', 'estado_factura', 'fecha_entrega',
            ])
            ->map(fn ($fila) => (array) $fila)
            ->all());
    }

    public function findById(int $id): ?array
    {
        return $this->guard(function () use ($id): ?array {
            $fila = DB::table('factura')->where('id_factura', $id)->first();
            return $fila === null ? null : (array) $fila;
        });
    }

    /** @return array[] */
    public function findDetalle(int $idFactura): array
    {
        return $this->guard(fn () => DB::table('detalle_factura')
            ->where('id_factura', $idFactura)
            ->orderBy('id_detalle_factura')
            ->get(['id_detalle_factura', 'descripcion', 'cantidad', 'precio_unitario', 'subtotal'])
            ->map(fn ($fila) => (array) $fila)
            ->all());
    }

    /** Factura emitida (no anulada) de la reserva, o null. */
    public function findActivaPorReserva(int $idReserva): ?array
    {
        return $this->guard(function () use ($idReserva): ?array {
            $fila = DB::table('factura')
                ->where('id_reserva', $idReserva)
                ->where('estado_factura', 'Emitida')
                ->first();
            return $fila === null ? null : (array) $fila;
        });
    }

    /** MySQL rechaza si la reserva no está en Check-out, tiene saldo pendiente o no tiene habitaciones. */
    public function generar(int $idReserva, string $numeroFactura, string $impuestos): void
    {
        $this->guard(fn () => DB::statement('CALL sp_generar_factura(?, ?, ?)', [
            $idReserva,
            $numeroFactura,
            $impuestos,
        ]));
    }

    public function registrarEntrega(int $id): void
    {
        $this->guard(fn () => DB::table('factura')
            ->where('id_factura', $id)
            ->update(['fecha_entrega' => DB::raw('NOW()')]));
    }

    public function anular(int $id): void
    {
        $this->guard(fn () => DB::table('factura')
            ->where('id_factura', $id)
            ->update(['estado_factura' => 'Anulada']));
    }
}
