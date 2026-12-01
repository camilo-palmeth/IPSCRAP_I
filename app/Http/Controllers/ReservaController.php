<?php

namespace App\Http\Controllers;

use App\Services\HuespedService;
use App\Services\ReservaService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


class ReservaController extends WebController
{
    private const REGLAS_BUSQUEDA = [
        'fecha_entrada' => 'required|date_format:Y-m-d',
        'fecha_salida' => 'required|date_format:Y-m-d|after:fecha_entrada',
        'personas' => 'required|integer|between:1,255',
    ];

    private const MENSAJES_RESERVA = [
        'in' => 'El valor del campo :attribute no es válido.',
    ] + self::MENSAJES;

    private const NOMBRES_RESERVA = [
        'id_habitacion' => 'habitación',
        'tipo_documento' => 'tipo de documento',
        'numero_documento' => 'número de documento',
    ] + self::NOMBRES;

    public function __construct(private ReservaService $service)
    {
    }

    public function index(Request $request)
    {
        $estado = mb_substr($request->string('estado')->trim()->toString(), 0, 30);
        $busqueda = mb_substr($request->string('q')->trim()->toString(), 0, 100);

        return view('reservas.index', [
            'reservas' => $this->service->listar($estado, $busqueda),
            'estados' => $this->service->estados(),
            'estadoSeleccionado' => $estado,
            'busqueda' => $busqueda,
        ]);
    }

    /** Paso 1: fechas y personas. Paso 2 (si hay búsqueda): elegir habitación e indicar el huésped. */
    public function create(Request $request)
    {
        $busqueda = null;
        $disponibles = null;

        if ($request->hasAny(['fecha_entrada', 'fecha_salida', 'personas'])) {
            $busqueda = $request->validate(self::REGLAS_BUSQUEDA, self::MENSAJES_RESERVA, self::NOMBRES_RESERVA);
            $disponibles = $this->service->habitacionesDisponibles(
                $busqueda['fecha_entrada'],
                $busqueda['fecha_salida'],
                (int) $busqueda['personas']
            );
        }

        return view('reservas.crear', [
            'busqueda' => $busqueda,
            'disponibles' => $disponibles,
            'tiposDocumento' => HuespedService::TIPOS_DOCUMENTO,
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate(
            self::REGLAS_BUSQUEDA + [
                'id_habitacion' => 'required|integer|min:1',
                'tipo_documento' => ['required', Rule::in(array_keys(HuespedService::TIPOS_DOCUMENTO))],
                'numero_documento' => 'required|string|max:30',
            ],
            self::MENSAJES_RESERVA,
            self::NOMBRES_RESERVA
        );
        $idTrabajador = (int) $request->user()->getKey();

        return $this->intentar(function () use ($datos, $idTrabajador) {
            $id = $this->service->crearPresencial($datos, $idTrabajador);
            return redirect()->route('reservas.show', $id)->with('ok', 'Reserva registrada correctamente.');
        }, 'reservas.index');
    }

    public function show(int $id)
    {
        return $this->intentar(fn () => view('reservas.show', $this->service->obtener($id) + [
            'estados' => $this->service->estados(),
        ]), 'reservas.index');
    }

    public function cambiarEstado(Request $request, int $id)
    {
        $datos = $request->validate(['estado' => 'required|string|max:30'], self::MENSAJES_RESERVA, self::NOMBRES_RESERVA);

        return $this->intentar(function () use ($id, $datos) {
            $this->service->cambiarEstado($id, $datos['estado']);
            return redirect()->route('reservas.show', $id)->with('ok', 'Estado de la reserva actualizado correctamente.');
        }, 'reservas.index');
    }

    public function agregarHabitacion(Request $request, int $id)
    {
        $datos = $request->validate([
            'id_habitacion' => 'required|integer|min:1',
            'personas' => 'required|integer|between:1,255',
        ], self::MENSAJES_RESERVA, self::NOMBRES_RESERVA);

        return $this->intentar(function () use ($id, $datos) {
            $this->service->agregarHabitacion($id, (int) $datos['id_habitacion'], (int) $datos['personas']);
            return redirect()->route('reservas.show', $id)->with('ok', 'Habitación agregada a la reserva.');
        }, 'reservas.index');
    }

    public function quitarHabitacion(int $id, int $detalle)
    {
        return $this->intentar(function () use ($id, $detalle) {
            $this->service->quitarHabitacion($id, $detalle);
            return redirect()->route('reservas.show', $id)->with('ok', 'Habitación quitada de la reserva.');
        }, 'reservas.index');
    }
}
