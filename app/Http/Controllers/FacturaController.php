<?php

namespace App\Http\Controllers;

use App\Services\FacturaService;
use Illuminate\Http\Request;

class FacturaController extends WebController
{
    private const REGLAS = [
        'numero_factura' => 'required|string|max:30',
        'impuestos' => 'required|numeric|decimal:0,2|between:0,9999999999.99',
    ];

    private const MENSAJES_FACTURA = [
        'numeric' => 'El campo :attribute debe ser un número.',
        'decimal' => 'El campo :attribute admite como máximo 2 decimales.',
    ] + self::MENSAJES;

    private const NOMBRES_FACTURA = [
        'numero_factura' => 'número de factura',
        'impuestos' => 'impuestos',
    ] + self::NOMBRES;

    private const ESTADOS = ['Emitida', 'Anulada'];

    public function __construct(private FacturaService $service)
    {
    }

    public function index(Request $request)
    {
        $estado = in_array($request->query('estado'), self::ESTADOS, true) ? $request->query('estado') : null;

        return view('facturas.index', [
            'facturas' => $this->service->listar($estado),
            'estadoSeleccionado' => $estado,
            'estados' => self::ESTADOS,
        ]);
    }

    public function show(int $id)
    {
        return $this->intentar(fn () => view('facturas.show', $this->service->obtener($id)), 'facturas.index');
    }

    /** Formulario para facturar una reserva. */
    public function create(int $id)
    {
        return $this->intentar(fn () => view('facturas.form', $this->service->datosParaFacturar($id)), 'reservas.index');
    }

    public function store(Request $request, int $id)
    {
        $datos = $request->validate(self::REGLAS, self::MENSAJES_FACTURA, self::NOMBRES_FACTURA);

        return $this->intentar(function () use ($id, $datos) {
            $factura = $this->service->generar($id, $datos);
            return redirect()->route('facturas.show', $factura['id_factura'])->with('ok', 'Factura generada correctamente.');
        }, 'reservas.index');
    }

    public function entrega(int $id)
    {
        return $this->intentar(function () use ($id) {
            $this->service->registrarEntrega($id);
            return redirect()->route('facturas.show', $id)->with('ok', 'Entrega de la factura registrada correctamente.');
        }, 'facturas.index');
    }

    public function anular(int $id)
    {
        return $this->intentar(function () use ($id) {
            $this->service->anular($id);
            return redirect()->route('facturas.show', $id)->with('ok', 'Factura anulada correctamente.');
        }, 'facturas.index');
    }
}
