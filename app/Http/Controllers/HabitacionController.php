<?php

namespace App\Http\Controllers;

use App\Services\EstadoHabitacionService;
use App\Services\HabitacionService;
use App\Services\TipoHabitacionService;
use Illuminate\Http\Request;

class HabitacionController extends WebController
{
    private const REGLAS_BASE = [
        'id_tipo_habitacion' => 'required|integer|min:1',
        'torre' => 'required|integer|between:1,255',
        'piso' => 'required|integer|between:1,255',
        'numero_habitacion' => 'required|integer|between:1,65535',
    ];

    public function __construct(
        private HabitacionService $service,
        private TipoHabitacionService $tipos,
        private EstadoHabitacionService $estados
    ) {
    }

    public function index()
    {
        return view('habitaciones.index', [
            'habitaciones' => $this->service->listar(),
            'estados' => $this->estados->listar(),
        ]);
    }

    public function disponibles(Request $request)
    {
        $resultados = null;
        $personas = null;

        if ($request->filled('fecha_entrada') || $request->filled('fecha_salida')) {
            $datos = $request->validate([
                'fecha_entrada' => 'required|date_format:Y-m-d',
                'fecha_salida' => 'required|date_format:Y-m-d|after:fecha_entrada',
                'personas' => 'nullable|integer|between:1,255',
            ], self::MENSAJES, self::NOMBRES);

            $personas = isset($datos['personas']) ? (int) $datos['personas'] : null;
            $resultados = $this->service->disponibles($datos['fecha_entrada'], $datos['fecha_salida'], $personas);
        }

        return view('habitaciones.disponibles', ['resultados' => $resultados]);
    }

    public function create()
    {
        return view('habitaciones.form', [
            'habitacion' => null,
            'tipos' => $this->tipos->listar(),
            'estados' => $this->estados->listar(),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate(
            self::REGLAS_BASE + ['id_estado_habitacion' => 'required|integer|min:1'],
            self::MENSAJES,
            self::NOMBRES
        );

        return $this->intentar(function () use ($datos) {
            $this->service->crear($datos);
            return redirect()->route('habitaciones.index')->with('ok', 'Habitación registrada correctamente.');
        }, 'habitaciones.index');
    }

    public function edit(int $id)
    {
        return $this->intentar(fn () => view('habitaciones.form', [
            'habitacion' => $this->service->obtenerRegistro($id),
            'tipos' => $this->tipos->listar(),
            'estados' => $this->estados->listar(),
        ]), 'habitaciones.index');
    }

    public function update(Request $request, int $id)
    {
        $datos = $request->validate(self::REGLAS_BASE, self::MENSAJES, self::NOMBRES);

        return $this->intentar(function () use ($id, $datos) {
            $this->service->actualizar($id, $datos);
            return redirect()->route('habitaciones.index')->with('ok', 'Habitación actualizada correctamente.');
        }, 'habitaciones.index');
    }

    public function cambiarEstado(Request $request, int $id)
    {
        $datos = $request->validate(['estado' => 'required|string|max:30'], self::MENSAJES, self::NOMBRES);

        return $this->intentar(function () use ($id, $datos) {
            $this->service->cambiarEstado($id, $datos['estado']);
            return redirect()->route('habitaciones.index')->with('ok', 'Estado de la habitación actualizado correctamente.');
        }, 'habitaciones.index');
    }

    public function destroy(int $id)
    {
        return $this->intentar(function () use ($id) {
            $this->service->eliminar($id);
            return redirect()->route('habitaciones.index')->with('ok', 'Habitación eliminada correctamente.');
        }, 'habitaciones.index');
    }
}
