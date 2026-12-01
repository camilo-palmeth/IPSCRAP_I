@extends('layouts.app')

@section('titulo', $rol ? 'Editar rol' : 'Nuevo rol')

@section('contenido')
    @php
        $esBase = $rol['es_base'] ?? false;
        $activo = old('activo', $rol['activo'] ?? true);
        $marcados = session()->hasOldInput()
            ? array_map('intval', (array) old('permisos', []))
            : ($rol['permisos'] ?? []);
    @endphp

    <h1>{{ $rol ? 'Editar rol' : 'Nuevo rol' }}</h1>

    <div class="card">
        <form method="POST" action="{{ $rol ? route('roles.update', $rol['id_rol']) : route('roles.store') }}">
            @csrf
            @if ($rol)
                @method('PUT')
            @endif

            <label for="codigo">Código</label>
            @if ($rol)
                <input id="codigo" type="text" value="{{ $rol['codigo'] }}" disabled>
            @else
                <input id="codigo" name="codigo" type="text" maxlength="20" value="{{ old('codigo') }}" required>
            @endif

            <label for="nombre_rol">Nombre del rol</label>
            <input id="nombre_rol" name="nombre_rol" type="text" maxlength="50"
                   value="{{ old('nombre_rol', $rol['nombre_rol'] ?? '') }}" required>

            <label for="tipo_actor">Tipo de actor</label>
            @if ($rol)
                <input id="tipo_actor" type="text" value="{{ $rol['tipo_actor'] }}" disabled>
            @else
                <select id="tipo_actor" name="tipo_actor" required>
                    @foreach (['INTERNO', 'CLIENTE', 'SISTEMA'] as $tipo)
                        <option value="{{ $tipo }}" @selected(old('tipo_actor') === $tipo)>{{ $tipo }}</option>
                    @endforeach
                </select>
            @endif

            <label for="nivel_acceso">Nivel de acceso</label>
            <input id="nivel_acceso" name="nivel_acceso" type="number" min="1" max="65535" class="corto"
                   value="{{ old('nivel_acceso', $rol['nivel_acceso'] ?? '') }}" required>

            <label for="descripcion">Descripción</label>
            <input id="descripcion" name="descripcion" type="text" maxlength="255"
                   value="{{ old('descripcion', $rol['descripcion'] ?? '') }}">

            <label>
                <input type="hidden" name="activo" value="0">
                <input type="checkbox" name="activo" value="1" style="width:auto"
                       @checked($activo) @disabled($esBase)>
                Rol activo
                @if ($esBase)
                    <small>(los roles base no se pueden desactivar)</small>
                @endif
            </label>

            <label>Permisos</label>
            @foreach ($permisos as $permiso)
                <div>
                    <label style="font-weight: normal; margin-top: 4px;">
                        <input type="checkbox" name="permisos[]" value="{{ $permiso['id_permiso'] }}"
                               style="width:auto" @checked(in_array($permiso['id_permiso'], $marcados, true))>
                        <strong>{{ $permiso['codigo'] }}</strong> — {{ $permiso['descripcion'] }}
                    </label>
                </div>
            @endforeach

            <p style="margin-top: 16px;">
                <button type="submit" class="btn">Guardar</button>
                <a class="btn gris" href="{{ route('roles.index') }}">Cancelar</a>
            </p>
        </form>
    </div>
@endsection
