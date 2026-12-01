<?php

namespace App\Http\Controllers;

use App\Services\ConsumoService;
use Illuminate\Http\Request;

class ConsumoController extends WebController
{
    private const REGLAS = [
        'id_servicio' => 'required|integer|min:1',
        'cantidad' => 'required|integer|between:1,9999',
    ];

    private const NOMBRES_CONSUMO = [
        'id_servicio' => 'servicio',
        'cantidad' => 'cantidad',
    ] + self::NOMBRES;

    public function __construct(private ConsumoService $service)
    {
    }

    public function index(int $id)
    {
        return $this->intentar(
            fn () => view('consumos.index', $this->service->obtener($id)),
            'reservas.index'
        );
    }

    public function store(Request $request, int $id)
    {
        $datos = $request->validate(self::REGLAS, self::MENSAJES, self::NOMBRES_CONSUMO);

        return $this->intentar(function () use ($id, $datos) {
            $this->service->agregar($id, (int) $datos['id_servicio'], (int) $datos['cantidad']);
            return redirect()->route('consumos.index', $id)->with('ok', 'Servicio cargado a la reserva.');
        }, 'reservas.index');
    }

    public function destroy(int $id, int $consumo)
    {
        return $this->intentar(function () use ($id, $consumo) {
            $this->service->quitar($id, $consumo);
            return redirect()->route('consumos.index', $id)->with('ok', 'Consumo eliminado de la reserva.');
        }, 'reservas.index');
    }
}
