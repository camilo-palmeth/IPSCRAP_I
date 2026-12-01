<?php

namespace App\Http\Controllers;

use App\Services\TipoHabitacionService;
use Illuminate\Http\Request;

class TipoHabitacionController extends WebController
{
    private const REGLAS = [
        'tipo_habitacion' => 'required|string|max:30',
        'descripcion' => 'required|string|max:255',
        'capacidad_min' => 'required|integer|between:1,255',
        'capacidad_max' => 'required|integer|between:1,255',
    ];

    public function __construct(private TipoHabitacionService $service)
    {
    }

    public function index()
    {
        return view('tipos.index', ['tipos' => $this->service->listar()]);
    }

    public function create()
    {
        return view('tipos.form', ['tipo' => null]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate(self::REGLAS, self::MENSAJES, self::NOMBRES);

        return $this->intentar(function () use ($datos) {
            $this->service->crear($datos);
            return redirect()->route('tipos.index')->with('ok', 'Tipo de habitación registrado correctamente.');
        }, 'tipos.index');
    }

    public function edit(int $id)
    {
        return $this->intentar(
            fn () => view('tipos.form', ['tipo' => $this->service->obtener($id)]),
            'tipos.index'
        );
    }

    public function update(Request $request, int $id)
    {
        $datos = $request->validate(self::REGLAS, self::MENSAJES, self::NOMBRES);

        return $this->intentar(function () use ($id, $datos) {
            $this->service->actualizar($id, $datos);
            return redirect()->route('tipos.index')->with('ok', 'Tipo de habitación actualizado correctamente.');
        }, 'tipos.index');
    }

    public function destroy(int $id)
    {
        return $this->intentar(function () use ($id) {
            $this->service->eliminar($id);
            return redirect()->route('tipos.index')->with('ok', 'Tipo de habitación eliminado correctamente.');
        }, 'tipos.index');
    }
}
