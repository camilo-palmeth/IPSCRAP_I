<?php

namespace App\Http\Controllers;

use App\Exceptions\AppException;
use Illuminate\Http\RedirectResponse;

/** Base de los controladores con pantallas: mensajes en español y manejo de errores de la base de datos. */
abstract class WebController extends Controller
{
    protected const MENSAJES = [
        'required' => 'El campo :attribute es obligatorio.',
        'integer' => 'El campo :attribute debe ser un número entero.',
        'string' => 'El campo :attribute debe ser un texto.',
        'max' => ['string' => 'El campo :attribute no puede superar :max caracteres.'],
        'min' => ['numeric' => 'El campo :attribute debe ser al menos :min.'],
        'between' => ['numeric' => 'El campo :attribute debe estar entre :min y :max.'],
        'date_format' => 'El campo :attribute debe tener el formato AAAA-MM-DD.',
        'after' => 'La fecha de salida debe ser posterior a la fecha de entrada.',
    ];

    protected const NOMBRES = [
        'tipo_habitacion' => 'tipo de habitación',
        'descripcion' => 'descripción',
        'capacidad_min' => 'capacidad mínima',
        'capacidad_max' => 'capacidad máxima',
        'id_tipo_habitacion' => 'tipo de habitación',
        'id_estado_habitacion' => 'estado',
        'torre' => 'torre',
        'piso' => 'piso',
        'numero_habitacion' => 'número de habitación',
        'fecha_entrada' => 'fecha de entrada',
        'fecha_salida' => 'fecha de salida',
        'personas' => 'personas',
        'estado' => 'estado',
    ];

    /**
     * Ejecuta la acción. Si MySQL o el servicio rechazan la operación (AppException),
     * vuelve a la pantalla anterior mostrando el mensaje; si no existe el registro, va al listado.
     */
    protected function intentar(callable $accion, string $rutaListado): mixed
    {
        try {
            return $accion();
        } catch (AppException $e) {
            if ($e->getHttpCode() === 404) {
                return redirect()->route($rutaListado)->with('error', $e->getMessage());
            }
            return $this->volverConError($e);
        }
    }

    private function volverConError(AppException $e): RedirectResponse
    {
        return back()->withInput()->withErrors($e->getErrors())->with('error', $e->getMessage());
    }
}
