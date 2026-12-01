<?php

namespace App\Http\Controllers;

use App\Services\TrabajadorService;
use Illuminate\Http\Request;

class TrabajadorController extends WebController
{
    private const REGLAS_BASE = [
        'id_rol' => 'required|integer|min:1',
        'nombre_usuario' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/'],
        'nombres' => 'required|string|max:100',
        'apellidos' => 'required|string|max:100',
        'correo' => 'required|email|max:100',
    ];

    private const REGLA_PASSWORD_CREAR = 'required|string|min:8|max:72|confirmed';
    private const REGLA_PASSWORD_EDITAR = 'nullable|string|min:8|max:72|confirmed';

    /** Lo que está a la izquierda tiene prioridad sobre WebController::MENSAJES. */
    private const MENSAJES_TRABAJADOR = [
        'min' => [
            'numeric' => 'El campo :attribute debe ser al menos :min.',
            'string' => 'El campo :attribute debe tener al menos :min caracteres.',
        ],
        'email' => 'El campo :attribute debe ser un correo electrónico válido.',
        'confirmed' => 'La confirmación de la contraseña no coincide.',
        'regex' => 'El campo :attribute solo admite letras, números, punto, guion y guion bajo.',
    ] + self::MENSAJES;

    private const NOMBRES_TRABAJADOR = [
        'id_rol' => 'rol',
        'nombre_usuario' => 'usuario',
        'nombres' => 'nombres',
        'apellidos' => 'apellidos',
        'correo' => 'correo electrónico',
        'password' => 'contraseña',
    ] + self::NOMBRES;

    public function __construct(private TrabajadorService $service)
    {
    }

    public function index()
    {
        return view('trabajadores.index', ['trabajadores' => $this->service->listar()]);
    }

    public function create()
    {
        return view('trabajadores.form', [
            'trabajador' => null,
            'roles' => $this->service->rolesAsignables(),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate(
            self::REGLAS_BASE + ['password' => self::REGLA_PASSWORD_CREAR],
            self::MENSAJES_TRABAJADOR,
            self::NOMBRES_TRABAJADOR
        );
        $datos['activo'] = $request->boolean('activo');

        return $this->intentar(function () use ($datos) {
            $this->service->crear($datos);
            return redirect()->route('trabajadores.index')->with('ok', 'Trabajador registrado correctamente.');
        }, 'trabajadores.index');
    }

    public function edit(int $id)
    {
        return $this->intentar(fn () => view('trabajadores.form', [
            'trabajador' => $this->service->obtener($id),
            'roles' => $this->service->rolesAsignables(),
        ]), 'trabajadores.index');
    }

    public function update(Request $request, int $id)
    {
        $datos = $request->validate(
            self::REGLAS_BASE + ['password' => self::REGLA_PASSWORD_EDITAR],
            self::MENSAJES_TRABAJADOR,
            self::NOMBRES_TRABAJADOR
        );
        $datos['activo'] = $request->boolean('activo');

        return $this->intentar(function () use ($id, $datos) {
            $this->service->actualizar($id, $datos);
            return redirect()->route('trabajadores.index')->with('ok', 'Trabajador actualizado correctamente.');
        }, 'trabajadores.index');
    }
}
