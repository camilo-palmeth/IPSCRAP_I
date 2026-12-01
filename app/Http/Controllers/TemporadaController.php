<?php

namespace App\Http\Controllers;

use App\Services\TemporadaService;
use Illuminate\Http\Request;

class TemporadaController extends WebController
{
    private const REGLAS = [
        'nombre_temporada' => 'required|string|max:50',
        'fecha_inicio' => 'required|date_format:Y-m-d',
        'fecha_fin' => 'required|date_format:Y-m-d|after_or_equal:fecha_inicio',
    ];

    private const MENSAJES_TEMPORADA = [
        'after_or_equal' => 'La fecha de fin no puede ser anterior a la fecha de inicio.',
    ] + self::MENSAJES;

    private const NOMBRES_TEMPORADA = [
        'nombre_temporada' => 'nombre de la temporada',
        'fecha_inicio' => 'fecha de inicio',
        'fecha_fin' => 'fecha de fin',
    ] + self::NOMBRES;

    public function __construct(private TemporadaService $service)
    {
    }

    public function index()
    {
        return view('temporadas.index', ['temporadas' => $this->service->listar()]);
    }

    public function create()
    {
        return view('temporadas.form', ['temporada' => null]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate(self::REGLAS, self::MENSAJES_TEMPORADA, self::NOMBRES_TEMPORADA);

        return $this->intentar(function () use ($datos) {
            $this->service->crear($datos);
            return redirect()->route('temporadas.index')->with('ok', 'Temporada registrada correctamente.');
        }, 'temporadas.index');
    }

    public function edit(int $id)
    {
        return $this->intentar(
            fn () => view('temporadas.form', ['temporada' => $this->service->obtener($id)]),
            'temporadas.index'
        );
    }

    public function update(Request $request, int $id)
    {
        $datos = $request->validate(self::REGLAS, self::MENSAJES_TEMPORADA, self::NOMBRES_TEMPORADA);

        return $this->intentar(function () use ($id, $datos) {
            $this->service->actualizar($id, $datos);
            return redirect()->route('temporadas.index')->with('ok', 'Temporada actualizada correctamente.');
        }, 'temporadas.index');
    }

    public function destroy(int $id)
    {
        return $this->intentar(function () use ($id) {
            $this->service->eliminar($id);
            return redirect()->route('temporadas.index')->with('ok', 'Temporada eliminada correctamente.');
        }, 'temporadas.index');
    }
}
