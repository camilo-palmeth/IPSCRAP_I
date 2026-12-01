<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConceptoPagoRequest;
use App\Services\ConceptoPagoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConceptoPagoController extends Controller
{
    public function __construct(private ConceptoPagoService $conceptos)
    {
    }

    public function index(): View
    {
        return view('conceptos_pago.index', ['conceptos' => $this->conceptos->listar()]);
    }

    public function create(): View
    {
        return view('conceptos_pago.form', ['concepto' => null]);
    }

    public function store(ConceptoPagoRequest $request): RedirectResponse
    {
        $this->conceptos->crear($request->validated());

        return redirect()->route('conceptos_pago.index')->with('exito', 'Concepto de pago creado correctamente.');
    }

    public function edit(int $id): View
    {
        return view('conceptos_pago.form', ['concepto' => $this->conceptos->obtener($id)]);
    }

    public function update(ConceptoPagoRequest $request, int $id): RedirectResponse
    {
        $this->conceptos->actualizar($id, $request->validated());

        return redirect()->route('conceptos_pago.index')->with('exito', 'Concepto de pago actualizado correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->conceptos->eliminar($id);

        return redirect()->route('conceptos_pago.index')->with('exito', 'Concepto de pago eliminado correctamente.');
    }
}
