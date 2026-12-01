@extends('layouts.app')
@section('titulo', 'Cuenta del huésped')

@section('contenido')
    @php $activo = old('activo', $cuenta['activo'] ?? true); @endphp

    <h1>Cuenta web de {{ $huesped['nombres'] }} {{ $huesped['apellidos'] }}</h1>
    <p>{{ $huesped['tipo_documento'] }} {{ $huesped['numero_documento'] }}
        — {{ $cuenta ? 'Tiene cuenta' : 'Todavía no tiene cuenta' }}</p>

    <div class="card">
        <form method="POST" action="{{ route('huespedes.cuenta.guardar', $huesped['id_huesped']) }}">
            @csrf
            @method('PUT')

            <label for="nombre_usuario">Usuario</label>
            <input id="nombre_usuario" name="nombre_usuario" maxlength="60" autocomplete="off"
                   value="{{ old('nombre_usuario', $cuenta['nombre_usuario'] ?? '') }}">

            <label for="password">
                {{ $cuenta ? 'Nueva contraseña (déjala vacía para no cambiarla)' : 'Contraseña (mínimo 8 caracteres)' }}
            </label>
            <input id="password" name="password" type="password" maxlength="72" autocomplete="new-password">

            <label for="password_confirmation">Confirmar contraseña</label>
            <input id="password_confirmation" name="password_confirmation" type="password" maxlength="72"
                   autocomplete="new-password">

            <label>
                <input type="hidden" name="activo" value="0">
                <input type="checkbox" name="activo" value="1" style="width:auto" @checked($activo)>
                Cuenta activa
            </label>

            <p>
                <button class="btn" type="submit">Guardar</button>
                <a class="btn gris" href="{{ route('huespedes.index') }}">Cancelar</a>
            </p>
        </form>
    </div>
@endsection
