<?php

namespace App\Http\Controllers;

use App\Services\HuespedService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HuespedController extends WebController
{
    private const REGLAS_CUENTA = [
        'nombre_usuario' => ['required', 'string', 'max:60', 'regex:/^[A-Za-z0-9._-]+$/'],
        'password' => 'nullable|string|min:8|max:72|confirmed',
    ];

    private const MENSAJES_HUESPED = [
        'min' => [
            'numeric' => 'El campo :attribute debe ser al menos :min.',
            'string' => 'El campo :attribute debe tener al menos :min caracteres.',
        ],
        'in' => 'El valor del campo :attribute no es válido.',
        'email' => 'El campo :attribute debe ser un correo electrónico válido.',
        'regex' => 'El campo :attribute contiene caracteres no permitidos.',
        'confirmed' => 'La confirmación de la contraseña no coincide.',
    ] + self::MENSAJES;

    private const NOMBRES_HUESPED = [
        'tipo_documento' => 'tipo de documento',
        'numero_documento' => 'número de documento',
        'nombres' => 'nombres',
        'apellidos' => 'apellidos',
        'telefono' => 'teléfono',
        'correo' => 'correo electrónico',
        'nombre_usuario' => 'usuario',
        'password' => 'contraseña',
    ] + self::NOMBRES;

    public function __construct(private HuespedService $service)
    {
    }

    public function index(Request $request)
    {
        $busqueda = mb_substr($request->string('q')->trim()->toString(), 0, 100);

        return view('huespedes.index', [
            'huespedes' => $this->service->listar($busqueda),
            'busqueda' => $busqueda,
        ]);
    }

    public function create()
    {
        return view('huespedes.form', [
            'huesped' => null,
            'tiposDocumento' => HuespedService::TIPOS_DOCUMENTO,
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate($this->reglasHuesped(), self::MENSAJES_HUESPED, self::NOMBRES_HUESPED);

        return $this->intentar(function () use ($datos) {
            $this->service->crear($datos);
            return redirect()->route('huespedes.index')->with('ok', 'Huésped registrado correctamente.');
        }, 'huespedes.index');
    }

    public function edit(int $id)
    {
        return $this->intentar(fn () => view('huespedes.form', [
            'huesped' => $this->service->obtener($id),
            'tiposDocumento' => HuespedService::TIPOS_DOCUMENTO,
        ]), 'huespedes.index');
    }

    public function update(Request $request, int $id)
    {
        $datos = $request->validate($this->reglasHuesped(), self::MENSAJES_HUESPED, self::NOMBRES_HUESPED);

        return $this->intentar(function () use ($id, $datos) {
            $this->service->actualizar($id, $datos);
            return redirect()->route('huespedes.index')->with('ok', 'Huésped actualizado correctamente.');
        }, 'huesped.index');
    }

    public function cuenta(int $id)
    {
        return $this->intentar(
            fn () => view('huespedes.cuenta', $this->service->obtenerCuenta($id)),
            'huespedes.index'
        );
    }

    public function guardarCuenta(Request $request, int $id)
    {
        $datos = $request->validate(self::REGLAS_CUENTA, self::MENSAJES_HUESPED, self::NOMBRES_HUESPED);
        $datos['activo'] = $request->boolean('activo');

        return $this->intentar(function () use ($id, $datos) {
            $this->service->guardarCuenta($id, $datos);
            return redirect()->route('huespedes.index')->with('ok', 'Cuenta del huésped guardada correctamente.');
        }, 'huespedes.index');
    }

    private function reglasHuesped(): array
    {
        return [
            'tipo_documento' => ['required', Rule::in(array_keys(HuespedService::TIPOS_DOCUMENTO))],
            'numero_documento' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9-]+$/'],
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+()\s-]+$/'],
            'correo' => 'nullable|email|max:100',
        ];
    }
}