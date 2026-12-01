<?php

namespace App\Http\Controllers;

use App\Http\Requests\MetodoPagoRequest;
use App\Services\MetodoPagoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MetodoPagoController extends Controller
{
    public function __construct(private MetodoPagoService $metodos)
    {
    }

    public function index(): View
    {
        return view('metodos_pago.index', ['metodos' => $this->metodos->listar()]);
    }

    public function create(): View
    {
        return view('metodos_pago.form', ['metodo' => null]);
    }

    public function store(MetodoPagoRequest $request): RedirectResponse
    {
        $this->metodos->crear($request->validated());

        return redirect()->route('metodos_pago.index')->with('exito', 'Método de pago creado correctamente.');
    }

    public function edit(int $id): View
    {
        return view('metodos_pago.form', ['metodo' => $this->metodos->obtener($id)]);
    }

    public function update(MetodoPagoRequest $request, int $id): RedirectResponse
    {
        $this->metodos->actualizar($id, $request->validated());

        return redirect()->route('metodos_pago.index')->with('exito', 'Método de pago actualizado correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->metodos->eliminar($id);

        return redirect()->route('metodos_pago.index')->with('exito', 'Método de pago eliminado correctamente.');
    }
}
