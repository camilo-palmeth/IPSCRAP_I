<?php

namespace App\Http\Controllers;

use App\Services\ServicioService;
use App\Services\TarifaServicioService;
use App\Services\TemporadaService;
use Illuminate\Http\Request;

class TarifaServicioController extends WebController
{
    private const REGLAS = [
        'id_servicio' => 'required|integer|min:1',
        'id_temporada' => 'required|integer|min:1',
        'precio_servicio' => 'required|numeric|decimal:0,2|between:0.01,99999999.99',
    ];

    private const MENSAJES_TARIFA = [
        'numeric' => 'El campo :attribute debe ser un número.',
        'decimal' => 'El campo :attribute admite como máximo 2 decimales.',
    ] + self::MENSAJES;

    private const NOMBRES_TARIFA = [
        'id_servicio' => 'servicio',
        'id_temporada' => 'temporada',
        'precio_servicio' => 'precio del servicio',
    ] + self::NOMBRES;

    public function __construct(
        private TarifaServicioService $service,
        private ServicioService $servicios,
        private TemporadaService $temporadas
    ) {
    }

    public function index(Request $request)
    {
        $idTemporada = $request->integer('temporada') ?: null;

        return view('tarifas_servicio.index', [
            'tarifas' => $this->service->listar($idTemporada),
            'temporadas' => $this->temporadas->listar(),
            'temporadaSeleccionada' => $idTemporada,
        ]);
    }

    public function create()
    {
        return view('tarifas_servicio.form', [
            'tarifa' => null,
            'servicios' => $this->servicios->listar(),
            'temporadas' => $this->temporadas->listar(),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate(self::REGLAS, self::MENSAJES_TARIFA, self::NOMBRES_TARIFA);

        return $this->intentar(function () use ($datos) {
            $this->service->crear($datos);
            return redirect()->route('tarifas_servicio.index')->with('ok', 'Tarifa de servicio registrada correctamente.');
        }, 'tarifas_servicio.index');
    }

    public function edit(int $id)
    {
        return $this->intentar(fn () => view('tarifas_servicio.form', [
            'tarifa' => $this->service->obtener($id),
            'servicios' => $this->servicios->listar(),
            'temporadas' => $this->temporadas->listar(),
        ]), 'tarifas_servicio.index');
    }

    public function update(Request $request, int $id)
    {
        $datos = $request->validate(self::REGLAS, self::MENSAJES_TARIFA, self::NOMBRES_TARIFA);

        return $this->intentar(function () use ($id, $datos) {
            $this->service->actualizar($id, $datos);
            return redirect()->route('tarifas_servicio.index')->with('ok', 'Tarifa de servicio actualizada correctamente.');
        }, 'tarifas_servicio.index');
    }

    public function destroy(int $id)
    {
        return $this->intentar(function () use ($id) {
            $this->service->eliminar($id);
            return redirect()->route('tarifas_servicio.index')->with('ok', 'Tarifa de servicio eliminada correctamente.');
        }, 'tarifas_servicio.index');
    }
}
