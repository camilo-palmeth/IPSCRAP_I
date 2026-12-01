<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

/**
 * Reservas. Las reservas presenciales se crean con sp_crear_reserva_presencial y el estado se cambia con
 * sp_actualizar_estado_reserva. El precio y las noches de cada habitación los calcula el trigger de detalle_reserva.
 */
class ReservaRepository extends BaseRepository
{
    /** Máximo de filas del listado: para ver más, se afinan los filtros. */
    public const LIMITE_LISTADO = 200;

    /**
     * Reservas con huésped, estado, canal y totales de la cuenta (vw_estado_cuenta_reserva).
     *
     * @return array[]
     */
    public function findAll(?string $estado, ?string $texto): array
    {
        return $this->guard(function () use ($estado, $texto): array {
            $consulta = DB::table('reserva as r')
                ->join('estado_reserva as er', 'er.id_estado_reserva', '=', 'r.id_estado_reserva')
                ->join('canal_reserva as cr', 'cr.id_canal_reserva', '=', 'r.id_canal_reserva')
                ->join('huesped as h', 'h.id_huesped', '=', 'r.id_huesped')
                ->join('vw_estado_cuenta_reserva as c', 'c.id_reserva', '=', 'r.id_reserva')
                ->selectRaw(
                    "r.id_reserva, r.fecha_entrada, r.fecha_salida, er.nombre_estado, cr.nombre_canal,
                     CONCAT(h.nombres, ' ', h.apellidos) AS huesped, h.tipo_documento, h.numero_documento,
                     c.total_cuenta, c.saldo_pendiente,
                     (SELECT COUNT(*) FROM detalle_reserva d WHERE d.id_reserva = r.id_reserva) AS habitaciones"
                );

            if ($estado !== null && $estado !== '') {
                $consulta->where('er.nombre_estado', $estado);
            }

            if ($texto !== null && $texto !== '') {
                $patron = '%' . addcslashes($texto, '%_\\') . '%';
                $consulta->where(function ($q) use ($patron, $texto) {
                    $q->where('h.numero_documento', 'like', $patron)
                        ->orWhere('h.nombres', 'like', $patron)
                        ->orWhere('h.apellidos', 'like', $patron)
                        ->orWhereRaw("CONCAT(h.nombres, ' ', h.apellidos) like ?", [$patron]);
                    if (ctype_digit($texto)) {
                        $q->orWhere('r.id_reserva', (int) $texto);
                    }
                });
            }

            return $consulta
                ->orderByDesc('r.fecha_entrada')
                ->orderByDesc('r.id_reserva')
                ->limit(self::LIMITE_LISTADO)
                ->get()
                ->map(fn ($fila) => (array) $fila)
                ->all();
        });
    }

    /** @return string[] nombres de los estados, en su orden natural */
    public function nombresEstados(): array
    {
        return $this->guard(fn () => DB::table('estado_reserva')
            ->orderBy('id_estado_reserva')
            ->pluck('nombre_estado')
            ->all());
    }

    /**
     * Reserva completa: datos, habitaciones, cuenta, comprobantes y origen online. Null si no existe.
     *
     * @return array{reserva: array, habitaciones: array[], cuenta: ?array, comprobantes: array[], online: ?array}|null
     */
    public function findDetalle(int $id): ?array
    {
        return $this->guard(function () use ($id): ?array {
            $reserva = DB::table('reserva as r')
                ->join('estado_reserva as er', 'er.id_estado_reserva', '=', 'r.id_estado_reserva')
                ->join('canal_reserva as cr', 'cr.id_canal_reserva', '=', 'r.id_canal_reserva')
                ->join('huesped as h', 'h.id_huesped', '=', 'r.id_huesped')
                ->leftJoin('trabajador as t', 't.id_trabajador', '=', 'r.id_trabajador')
                ->where('r.id_reserva', $id)
                ->selectRaw(
                    "r.id_reserva, r.id_huesped, r.fecha_reserva, r.fecha_entrada, r.fecha_salida,
                     DATEDIFF(r.fecha_salida, r.fecha_entrada) AS noches, er.nombre_estado, cr.nombre_canal,
                     h.tipo_documento, h.numero_documento, CONCAT(h.nombres, ' ', h.apellidos) AS huesped,
                     h.correo, CONCAT(t.nombres, ' ', t.apellidos) AS trabajador"
                )
                ->first();

            if ($reserva === null) {
                return null;
            }

            $habitaciones = DB::table('detalle_reserva as d')
                ->join('habitacion as hb', 'hb.id_habitacion', '=', 'd.id_habitacion')
                ->join('tipo_habitacion as th', 'th.id_tipo_habitacion', '=', 'hb.id_tipo_habitacion')
                ->where('d.id_reserva', $id)
                ->orderBy('hb.numero_habitacion')
                ->get([
                    'd.id_detalle_reserva', 'hb.numero_habitacion', 'hb.torre', 'hb.piso', 'th.tipo_habitacion',
                    'd.cantidad_personas', 'd.precio_noche', 'd.cantidad_noches', 'd.subtotal',
                ])
                ->map(fn ($fila) => (array) $fila)
                ->all();

            $cuenta = DB::table('vw_estado_cuenta_reserva')->where('id_reserva', $id)->first();

            $comprobantes = DB::table('comprobante_reserva')
                ->where('id_reserva', $id)
                ->orderBy('id_comprobante')
                ->get(['correo_destino', 'estado_envio', 'fecha_envio'])
                ->map(fn ($fila) => (array) $fila)
                ->all();

            $online = DB::table('reserva_online')
                ->where('id_reserva', $id)
                ->first(['referencia_externa', 'correo_confirmacion', 'fecha_registro']);

            return [
                'reserva' => (array) $reserva,
                'habitaciones' => $habitaciones,
                'cuenta' => $cuenta === null ? null : (array) $cuenta,
                'comprobantes' => $comprobantes,
                'online' => $online === null ? null : (array) $online,
            ];
        });
    }

    /** Huésped por documento: id_huesped, tipo_documento, nombres, apellidos. */
    public function findHuespedPorDocumento(string $tipo, string $numero): ?array
    {
        return $this->guard(function () use ($tipo, $numero): ?array {
            $fila = DB::table('huesped')
                ->where('tipo_documento', $tipo)
                ->where('numero_documento', $numero)
                ->first(['id_huesped', 'tipo_documento', 'nombres', 'apellidos']);

            return $fila === null ? null : (array) $fila;
        });
    }

    /** Crea la reserva y su primera habitación con sp_crear_reserva_presencial; devuelve el id de la reserva. */
    public function crearPresencial(
        int $idHuesped,
        int $idTrabajador,
        string $entrada,
        string $salida,
        int $idHabitacion,
        int $personas
    ): int {
        return $this->guard(function () use ($idHuesped, $idTrabajador, $entrada, $salida, $idHabitacion, $personas): int {
            DB::statement(
                'CALL sp_crear_reserva_presencial(?, ?, ?, ?, ?, ?, @id_reserva_nueva)',
                [$idHuesped, $idTrabajador, $entrada, $salida, $idHabitacion, $personas]
            );

            return (int) DB::selectOne('SELECT @id_reserva_nueva AS id')->id;
        });
    }

    /** Cambia el estado con el procedimiento almacenado (una reserva cancelada no se reactiva). */
    public function updateEstado(int $idReserva, string $estado): void
    {
        $this->guard(fn () => DB::statement('CALL sp_actualizar_estado_reserva(?, ?)', [$idReserva, $estado]));
    }

    public function contarHabitaciones(int $idReserva): int
    {
        return $this->guard(fn () => (int) DB::table('detalle_reserva')->where('id_reserva', $idReserva)->count());
    }

    /** El trigger valida disponibilidad, capacidad, tarifa y estado, y calcula precio y noches. */
    public function agregarHabitacion(int $idReserva, int $idHabitacion, int $personas): void
    {
        $this->guard(fn () => DB::table('detalle_reserva')->insert([
            'id_reserva' => $idReserva,
            'id_habitacion' => $idHabitacion,
            'cantidad_personas' => $personas,
        ]));
    }

    /** @return int filas eliminadas (0 si el detalle no pertenece a la reserva). Falla con 422 si ya está facturada. */
    public function quitarHabitacion(int $idReserva, int $idDetalle): int
    {
        return $this->guard(fn () => DB::table('detalle_reserva')
            ->where('id_reserva', $idReserva)
            ->where('id_detalle_reserva', $idDetalle)
            ->delete());
    }
}
