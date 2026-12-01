<?php

namespace App\Http\Controllers;

use App\Http\Requests\PagoRequest;
use App\Services\PagoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PagoController extends Controller
{
    public function __construct(private PagoService $pagos)
    {
    }

    /** Pagos, devoluciones y estado de cuenta de una reserva. */
    public function index(int $reserva): View
    {
        return view('pagos.index', $this->pagos->obtener($reserva));
    }

    public function store(PagoRequest $request, int $reserva): RedirectResponse
    {
        $this->pagos->registrarPago($reserva, $request->validated());

        return redirect()->route('pagos.index', $reserva)->with('exito', 'Pago registrado correctamente.');
    }
}
