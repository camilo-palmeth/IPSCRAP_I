<?php

namespace App\Http\Controllers;

use App\Services\ServicioService;
use Illuminate\Http\Request;

class ServicioController extends WebController
{
    private const REGLAS = [
        'nombre_servicio' => 'required|string|max:80',
        'descripcion_servicio' => 'nullable|string|max:255',
    ];

    private const NOMBRES_SERVICIO = [
        'nombre_servicio' => 'nombre del servicio',
        'descripcion_servicio' => 'descripción',
    ] + self::NOMBRES;

    public function __construct(private ServicioService $service)
    {
    }

    public function index()
    {
        return view('servicios.index', ['servicios' => $this->service->listar()]);
    }

    public function create()
    {
        return view('servicios.form', ['servicio' => null]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate(self::REGLAS, self::MENSAJES, self::NOMBRES_SERVICIO);
        $datos['estado'] = $request->boolean('estado');

        return $this->intentar(function () use ($datos) {
            $this->service->crear($datos);
            return redirect()->route('servicios.index')->with('ok', 'Servicio registrado correctamente.');
        }, 'servicios.index');
    }

    public function edit(int $id)
    {
        return $this->intentar(
            fn () => view('servicios.form', ['servicio' => $this->service->obtener($id)]),
            'servicios.index'
        );
    }

    public function update(Request $request, int $id)
    {
        $datos = $request->validate(self::REGLAS, self::MENSAJES, self::NOMBRES_SERVICIO);
        $datos['estado'] = $request->boolean('estado');

        return $this->intentar(function () use ($id, $datos) {
            $this->service->actualizar($id, $datos);
            return redirect()->route('servicios.index')->with('ok', 'Servicio actualizado correctamente.');
        }, 'servicios.index');
    }

    public function destroy(int $id)
    {
        return $this->intentar(function () use ($id) {
            $this->service->eliminar($id);
            return redirect()->route('servicios.index')->with('ok', 'Servicio eliminado correctamente.');
        }, 'servicios.index');
    }
}
