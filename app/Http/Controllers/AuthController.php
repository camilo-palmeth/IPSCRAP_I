<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $datos = $request->validate(
            [
                'nombre_usuario' => 'required|string|max:50',
                'password' => 'required|string|max:72',
            ],
            [
                'required' => 'El campo :attribute es obligatorio.',
                'string' => 'El campo :attribute debe ser un texto.',
                'max' => ['string' => 'El campo :attribute no puede superar :max caracteres.'],
            ],
            ['nombre_usuario' => 'usuario', 'password' => 'contraseña']
        );

        try {
            // Solo entran trabajadores activos.
            $correcto = Auth::attempt([
                'nombre_usuario' => $datos['nombre_usuario'],
                'password' => $datos['password'],
                'activo' => 1,
            ]);
        } catch (RuntimeException) {
            // El hash guardado no es válido (por ejemplo, el texto de relleno del script SQL).
            $correcto = false;
        }

        if (!$correcto) {
            return back()
                ->withInput($request->only('nombre_usuario'))
                ->with('error', 'Usuario o contraseña incorrectos.');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('habitaciones.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}