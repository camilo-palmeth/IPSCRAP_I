<?php

namespace App\Http\Controllers;

use App\Services\EstadoHabitacionService;
use Illuminate\Contracts\View\View;

class EstadoHabitacionController extends WebController
{
    public function __construct(private EstadoHabitacionService $service)
    {
    }

    public function index(): View
    {
        return view('estados.index', ['estados' => $this->service->listar()]);
    }
}
