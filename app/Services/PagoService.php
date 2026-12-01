<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Repositories\ConceptoPagoRepository;
use App\Repositories\MetodoPagoRepository;
use App\Repositories\PagoRepository;

class PagoService
{
    public function __construct(
        private PagoRepository $pagos,
        private MetodoPagoRepository $metodos,
        private ConceptoPagoRepository $conceptos
    ) {
    }

    /**
     * @return array{reserva: array, cuenta: ?array, pagos: array[], devoluciones: array[], metodos: array[], conceptos: array[]}
     */
    public function obtener(int $idReserva): array
    {
        $reserva = $this->reserva($idReserva);

        return [
            'reserva' => $reserva,
            'cuenta' => $this->pagos->findCuenta($idReserva),
            'pagos' => $this->pagos->findPagos($idReserva),
            'devoluciones' => $this->pagos->findDevoluciones($idReserva),
            'metodos' => $this->metodos->findAll()->toArray(),
            'conceptos' => $this->conceptos->findAll()->toArray(),
        ];
    }

    /** MySQL rechaza pagos que superen el saldo exigible de la reserva. */
    public function registrarPago(int $idReserva, array $data): void
    {
        $this->reserva($idReserva);
        $this->pagos->registrarPago(
            $idReserva,
            (int) $data['id_metodo_pago'],
            (int) $data['id_concepto_pago'],
            (string) $data['valor'],
            $data['referencia'] ?? null
        );
    }

    /** MySQL rechaza devoluciones mayores a lo recibido o pasadas las 48 horas de la reserva. */
    public function registrarDevolucion(int $idReserva, array $data): void
    {
        $this->reserva($idReserva);
        $this->pagos->registrarDevolucion(
            $idReserva,
            (int) $data['id_metodo_devolucion'],
            (string) $data['valor_devolucion'],
            $data['motivo'] ?? null
        );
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
