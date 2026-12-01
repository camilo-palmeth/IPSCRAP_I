<?php

namespace App\Http\Controllers;

use App\Services\RolService;
use Illuminate\Http\Request;

class RolController extends WebController
{
    private const REGLAS_BASE = [
        'nombre_rol' => 'required|string|max:50',
        'nivel_acceso' => 'required|integer|between:1,65535',
        'descripcion' => 'nullable|string|max:255',
        'permisos' => 'nullable|array',
        'permisos.*' => 'integer|min:1',
    ];

    private const REGLAS_CREACION = [
        'codigo' => ['required', 'string', 'max:20', 'regex:/^[A-Z][A-Z0-9_]*$/'],
        'tipo_actor' => 'required|in:INTERNO,CLIENTE,SISTEMA',
    ];

    private const MENSAJES_ROL = self::MENSAJES + [
        'array' => 'El campo :attribute no es válido.',
        'in' => 'El valor del campo :attribute no es válido.',
        'regex' => 'El campo :attribute solo admite letras mayúsculas, números y guion bajo, y debe empezar por una letra.',
    ];

    private const NOMBRES_ROL = self::NOMBRES + [
        'codigo' => 'código',
        'nombre_rol' => 'nombre del rol',
        'nivel_acceso' => 'nivel de acceso',
        'tipo_actor' => 'tipo de actor',
        'descripcion' => 'descripción',
        'permisos' => 'permisos',
        'permisos.*' => 'permiso',
    ];

    public function __construct(private RolService $service)
    {
    }

    public function index()
    {
        return view('roles.index', ['roles' => $this->service->listar()]);
    }

    public function create()
    {
        return view('roles.form', [
            'rol' => null,
            'permisos' => $this->service->listarPermisos(),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate(
            self::REGLAS_BASE + self::REGLAS_CREACION,
            self::MENSAJES_ROL,
            self::NOMBRES_ROL
        );
        $datos['activo'] = $request->boolean('activo');
        $permisos = $datos['permisos'] ?? [];
        unset($datos['permisos']);

        return $this->intentar(function () use ($datos, $permisos) {
            $this->service->crear($datos, $permisos);
            return redirect()->route('roles.index')->with('ok', 'Rol registrado correctamente.');
        }, 'roles.index');
    }

    public function edit(int $id)
    {
        return $this->intentar(fn () => view('roles.form', [
            'rol' => $this->service->obtener($id),
            'permisos' => $this->service->listarPermisos(),
        ]), 'roles.index');
    }

    public function update(Request $request, int $id)
    {
        $datos = $request->validate(self::REGLAS_BASE, self::MENSAJES_ROL, self::NOMBRES_ROL);
        $datos['activo'] = $request->boolean('activo');
        $permisos = $datos['permisos'] ?? [];
        unset($datos['permisos']);

        return $this->intentar(function () use ($id, $datos, $permisos) {
            $this->service->actualizar($id, $datos, $permisos);
            return redirect()->route('roles.index')->with('ok', 'Rol actualizado correctamente.');
        }, 'roles.index');
    }
}
