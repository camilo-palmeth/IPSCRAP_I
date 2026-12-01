<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Repositories\FacturaRepository;
use App\Repositories\PagoRepository;

class FacturaService
{
    public function __construct(
        private FacturaRepository $facturas,
        private PagoRepository $pagos
    ) {
    }

    public function listar(?string $estado = null): array
    {
        return $this->facturas->findAll($estado);
    }

    /** @return array{factura: array, detalle: array[]} */
    public function obtener(int $id): array
    {
        return [
            'factura' => $this->existente($id),
            'detalle' => $this->facturas->findDetalle($id),
        ];
    }

    /** @return array{reserva: array, cuenta: ?array, activa: ?array} */
    public function datosParaFacturar(int $idReserva): array
    {
        return [
            'reserva' => $this->reserva($idReserva),
            'cuenta' => $this->pagos->findCuenta($idReserva),
            'activa' => $this->facturas->findActivaPorReserva($idReserva),
        ];
    }

    /** MySQL rechaza si la reserva no está en Check-out o si la cuenta (con impuestos) no está pagada. */
    public function generar(int $idReserva, array $data): array
    {
        $this->reserva($idReserva);

        if ($this->facturas->findActivaPorReserva($idReserva) !== null) {
            throw new AppException('La reserva ya tiene una factura emitida.', 409);
        }

        $this->facturas->generar(
            $idReserva,
            trim((string) $data['numero_factura']),
            (string) $data['impuestos']
        );

        $factura = $this->facturas->findActivaPorReserva($idReserva);
        if ($factura === null) {
            throw new AppException('No se pudo generar la factura.', 500);
        }
        return $factura;
    }

    public function registrarEntrega(int $id): void
    {
        $factura = $this->existente($id);

        if ($factura['estado_factura'] !== 'Emitida') {
            throw new AppException('Una factura anulada no admite registrar su entrega.', 409);
        }
        if ($factura['fecha_entrega'] !== null) {
            throw new AppException('La entrega de esta factura ya fue registrada.', 409);
        }

        $this->facturas->registrarEntrega($id);
    }

    public function anular(int $id): void
    {
        $factura = $this->existente($id);

        if ($factura['estado_factura'] === 'Anulada') {
            throw new AppException('La factura ya está anulada.', 409);
        }

        $this->facturas->anular($id);
    }

    private function existente(int $id): array
    {
        $factura = $this->facturas->findById($id);
        if ($factura === null) {
            throw new AppException('La factura no existe.', 404);
        }
        return $factura;
    }

    private function reserva(int $idReserva): array
    {
        $reserva = $this->pagos->findReserva($idReserva);
        if ($reserva === null) {
            throw new AppException('La reserva no existe.', 404);
        }
        return $reserva;
    }
}
