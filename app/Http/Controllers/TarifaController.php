<?php

namespace App\Http\Controllers;

use App\Services\TarifaService;
use App\Services\TemporadaService;
use App\Services\TipoHabitacionService;
use Illuminate\Http\Request;

class TarifaController extends WebController
{
    private const REGLAS = [
        'id_tipo_habitacion' => 'required|integer|min:1',
        'id_temporada' => 'required|integer|min:1',
        'cantidad_personas' => 'required|integer|between:1,255',
        'precio_noche' => 'required|numeric|decimal:0,2|between:0.01,99999999.99',
    ];

    private const MENSAJES_TARIFA = [
        'numeric' => 'El campo :attribute debe ser un número.',
        'decimal' => 'El campo :attribute admite como máximo 2 decimales.',
    ] + self::MENSAJES;

    private const NOMBRES_TARIFA = [
        'id_temporada' => 'temporada',
        'cantidad_personas' => 'cantidad de personas',
        'precio_noche' => 'precio por noche',
    ] + self::NOMBRES;

    public function __construct(
        private TarifaService $service,
        private TemporadaService $temporadas,
        private TipoHabitacionService $tipos
    ) {
    }

    public function index(Request $request)
    {
        $idTemporada = $request->integer('temporada') ?: null;

        return view('tarifas.index', [
            'tarifas' => $this->service->listar($idTemporada),
            'temporadas' => $this->temporadas->listar(),
            'temporadaSeleccionada' => $idTemporada,
        ]);
    }

    public function create()
    {
        return view('tarifas.form', [
            'tarifa' => null,
            'tipos' => $this->tipos->listar(),
            'temporadas' => $this->temporadas->listar(),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate(self::REGLAS, self::MENSAJES_TARIFA, self::NOMBRES_TARIFA);

        return $this->intentar(function () use ($datos) {
            $this->service->crear($datos);
            return redirect()->route('tarifas.index')->with('ok', 'Tarifa registrada correctamente.');
        }, 'tarifas.index');
    }

    public function edit(int $id)
    {
        return $this->intentar(fn () => view('tarifas.form', [
            'tarifa' => $this->service->obtener($id),
            'tipos' => $this->tipos->listar(),
            'temporadas' => $this->temporadas->listar(),
        ]), 'tarifas.index');
    }

    public function update(Request $request, int $id)
    {
        $datos = $request->validate(self::REGLAS, self::MENSAJES_TARIFA, self::NOMBRES_TARIFA);

        return $this->intentar(function () use ($id, $datos) {
            $this->service->actualizar($id, $datos);
            return redirect()->route('tarifas.index')->with('ok', 'Tarifa actualizada correctamente.');
        }, 'tarifas.index');
    }

    public function destroy(int $id)
    {
        return $this->intentar(function () use ($id) {
            $this->service->eliminar($id);
            return redirect()->route('tarifas.index')->with('ok', 'Tarifa eliminada correctamente.');
        }, 'tarifas.index');
    }
}
