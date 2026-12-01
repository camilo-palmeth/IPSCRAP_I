@extends('layouts.app')
@section('titulo', $trabajador ? 'Editar trabajador' : 'Nuevo trabajador')

@section('contenido')
    @php
        $activo = old('activo', $trabajador['activo'] ?? true);
        $rolActual = (int) old('id_rol', $trabajador['id_rol'] ?? 0);
    @endphp

    <h1>{{ $trabajador ? 'Editar trabajador' : 'Nuevo trabajador' }}</h1>
    <div class="card">
        <form method="POST"
              action="{{ $trabajador ? route('trabajadores.update', $trabajador['id_trabajador']) : route('trabajadores.store') }}">
            @csrf
            @if ($trabajador) @method('PUT') @endif

            <label for="nombres">Nombres</label>
            <input id="nombres" name="nombres" maxlength="100"
                   value="{{ old('nombres', $trabajador['nombres'] ?? '') }}">

            <label for="apellidos">Apellidos</label>
            <input id="apellidos" name="apellidos" maxlength="100"
                   value="{{ old('apellidos', $trabajador['apellidos'] ?? '') }}">

            <label for="correo">Correo electrónico</label>
            <input id="correo" name="correo" type="email" maxlength="100"
                   value="{{ old('correo', $trabajador['correo'] ?? '') }}">

            <label for="nombre_usuario">Usuario</label>
            <input id="nombre_usuario" name="nombre_usuario" maxlength="50" autocomplete="off"
                   value="{{ old('nombre_usuario', $trabajador['nombre_usuario'] ?? '') }}">

            <label for="id_rol">Rol</label>
            <select id="id_rol" name="id_rol">
                <option value="">Seleccione un rol</option>
                @foreach ($roles as $rol)
                    <option value="{{ $rol['id_rol'] }}" @selected($rolActual === $rol['id_rol'])>
                        {{ $rol['nombre_rol'] }}
                    </option>
                @endforeach
            </select>

            <label for="password">
                {{ $trabajador ? 'Nueva contraseña (déjala vacía para no cambiarla)' : 'Contraseña (mínimo 8 caracteres)' }}
            </label>
            <input id="password" name="password" type="password" maxlength="72" autocomplete="new-password">

            <label for="password_confirmation">Confirmar contraseña</label>
            <input id="password_confirmation" name="password_confirmation" type="password" maxlength="72"
                   autocomplete="new-password">

            <label>
                <input type="hidden" name="activo" value="0">
                <input type="checkbox" name="activo" value="1" style="width:auto" @checked($activo)>
                Trabajador activo
            </label>

            <p>
                <button class="btn" type="submit">Guardar</button>
                <a class="btn gris" href="{{ route('trabajadores.index') }}">Cancelar</a>
            </p>
        </form>
    </div>
@endsection
