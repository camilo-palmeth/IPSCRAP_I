<?php

namespace App\Http\Controllers;

use App\Http\Requests\DevolucionRequest;
use App\Services\PagoService;
use Illuminate\Http\RedirectResponse;

class DevolucionController extends Controller
{
    public function __construct(private PagoService $pagos)
    {
    }

    public function store(DevolucionRequest $request, int $reserva): RedirectResponse
    {
        $this->pagos->registrarDevolucion($reserva, $request->validated());

        return redirect()->route('pagos.index', $reserva)->with('exito', 'Devolución registrada correctamente.');
    }
}
