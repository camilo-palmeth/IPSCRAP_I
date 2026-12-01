<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Repositories\ConsumoRepository;

class ConsumoService
{
    public function __construct(private ConsumoRepository $consumos)
    {
    }

    /**
     * @return array{reserva: array, consumos: array[], total: float, servicios: array[]}
     *         'servicios' son los que se pueden cargar hoy (vacío si la reserva está cancelada).
     */
    public function obtener(int $idReserva): array
    {
        $reserva = $this->reserva($idReserva);
        $consumos = $this->consumos->findByReserva($idReserva);

        return [
            'reserva' => $reserva,
            'consumos' => $consumos,
            'total' => array_sum(array_map(fn (array $c) => (float) $c['subtotal'], $consumos)),
            'servicios' => $reserva['nombre_estado'] === 'Cancelada'
                ? []
                : $this->consumos->serviciosConTarifaVigente(),
        ];
    }

    /** El precio sale de la tarifa vigente; MySQL rechaza reservas canceladas o facturadas y servicios inactivos. */
    public function agregar(int $idReserva, int $idServicio, int $cantidad): void
    {
        $this->reserva($idReserva);
        $this->consumos->agregar($idReserva, $idServicio, $cantidad);
    }

    public function quitar(int $idReserva, int $idConsumo): void
    {
        $this->reserva($idReserva);

        if ($this->consumos->eliminar($idReserva, $idConsumo) === 0) {
            throw new AppException('El consumo no pertenece a esta reserva.', 404);
        }
    }

    private function reserva(int $idReserva): array
    {
        $reserva = $this->consumos->findReserva($idReserva);
        if ($reserva === null) {
            throw new AppException('La reserva no existe.', 404);
        }
        return $reserva;
    }
}
