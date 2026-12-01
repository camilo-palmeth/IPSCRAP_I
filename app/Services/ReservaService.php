<?php

namespace App\Services;

use App\Exceptions\AppException;
use App\Repositories\HabitacionRepository;
use App\Repositories\ReservaRepository;

class ReservaService
{
    public function __construct(
        private ReservaRepository $reservas,
        private HabitacionRepository $habitaciones
    ) {
    }

    public function listar(?string $estado, ?string $texto): array
    {
        return $this->reservas->findAll($estado, $texto);
    }

    /** @return string[] */
    public function estados(): array
    {
        return $this->reservas->nombresEstados();
    }

    /** Habitaciones libres en el rango (mismo criterio que sp_validar_detalle_reserva). */
    public function habitacionesDisponibles(string $entrada, string $salida, ?int $personas): array
    {
        return $this->habitaciones->findAvailable($entrada, $salida, $personas);
    }

    /**
     * Reserva con sus habitaciones, cuenta y comprobantes, más las habitaciones que todavía se le pueden agregar
     * ('disponibles', vacío si la reserva está cancelada).
     */
    public function obtener(int $id): array
    {
        $detalle = $this->reservas->findDetalle($id);
        if ($detalle === null) {
            throw new AppException('La reserva no existe.', 404);
        }

        $reserva = $detalle['reserva'];
        $detalle['disponibles'] = $reserva['nombre_estado'] === 'Cancelada'
            ? []
            : $this->habitaciones->findAvailable($reserva['fecha_entrada'], $reserva['fecha_salida'], null);

        return $detalle;
    }

    /**
     * Crea una reserva presencial con una habitación. El huésped se identifica por su documento.
     *
     * @param array{fecha_entrada:string,fecha_salida:string,personas:int,id_habitacion:int,tipo_documento:string,numero_documento:string} $data
     * @return int id de la reserva creada
     */
    public function crearPresencial(array $data, int $idTrabajador): int
    {
        $huesped = $this->reservas->findHuespedPorDocumento($data['tipo_documento'], $data['numero_documento']);
        if ($huesped === null) {
            $mensaje = 'No existe un huésped con ese documento. Regístralo primero en Huéspedes.';
            throw new AppException($mensaje, 422, ['numero_documento' => [$mensaje]]);
        }

        return $this->reservas->crearPresencial(
            (int) $huesped['id_huesped'],
            $idTrabajador,
            $data['fecha_entrada'],
            $data['fecha_salida'],
            (int) $data['id_habitacion'],
            (int) $data['personas']
        );
    }

    public function cambiarEstado(int $id, string $estado): void
    {
        $this->obtenerBasico($id);

        if (!in_array($estado, $this->estados(), true)) {
            $mensaje = 'El estado seleccionado no es válido.';
            throw new AppException($mensaje, 422, ['estado' => [$mensaje]]);
        }

        $this->reservas->updateEstado($id, $estado);
    }

    public function agregarHabitacion(int $idReserva, int $idHabitacion, int $personas): void
    {
        $this->obtenerBasico($idReserva);
        $this->reservas->agregarHabitacion($idReserva, $idHabitacion, $personas);
    }

    public function quitarHabitacion(int $idReserva, int $idDetalle): void
    {
        $this->obtenerBasico($idReserva);

        if ($this->reservas->contarHabitaciones($idReserva) <= 1) {
            throw new AppException(
                'Una reserva debe conservar al menos una habitación. Si ya no se necesita, cancélala.',
                409
            );
        }

        if ($this->reservas->quitarHabitacion($idReserva, $idDetalle) === 0) {
            throw new AppException('La habitación no pertenece a esta reserva.', 404);
        }
    }

    private function obtenerBasico(int $id): void
    {
        if ($this->reservas->findDetalle($id) === null) {
            throw new AppException('La reserva no existe.', 404);
        }
    }
}
