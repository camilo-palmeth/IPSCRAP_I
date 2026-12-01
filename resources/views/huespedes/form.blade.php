@extends('layouts.app')
@section('titulo', $huesped ? 'Editar huésped' : 'Nuevo huésped')

@section('contenido')
    @php $tipoActual = old('tipo_documento', $huesped['tipo_documento'] ?? ''); @endphp

    <h1>{{ $huesped ? 'Editar huésped' : 'Nuevo huésped' }}</h1>
    <div class="card">
        <form method="POST"
              action="{{ $huesped ? route('huespedes.update', $huesped['id_huesped']) : route('huespedes.store') }}">
            @csrf
            @if ($huesped) @method('PUT') @endif

            <label for="tipo_documento">Tipo de documento</label>
            <select id="tipo_documento" name="tipo_documento">
                <option value="">Seleccione un tipo</option>
                @foreach ($tiposDocumento as $codigo => $nombre)
                    <option value="{{ $codigo }}" @selected($tipoActual === $codigo)>{{ $codigo }} - {{ $nombre }}</option>
                @endforeach
            </select>

            <label for="numero_documento">Número de documento</label>
            <input id="numero_documento" name="numero_documento" maxlength="30"
                   value="{{ old('numero_documento', $huesped['numero_documento'] ?? '') }}">

            <label for="nombres">Nombres</label>
            <input id="nombres" name="nombres" maxlength="100"
                   value="{{ old('nombres', $huesped['nombres'] ?? '') }}">

            <label for="apellidos">Apellidos</label>
            <input id="apellidos" name="apellidos" maxlength="100"
                   value="{{ old('apellidos', $huesped['apellidos'] ?? '') }}">

            <label for="telefono">Teléfono (opcional)</label>
            <input id="telefono" name="telefono" maxlength="20"
                   value="{{ old('telefono', $huesped['telefono'] ?? '') }}">

            <label for="correo">Correo electrónico (opcional)</label>
            <input id="correo" name="correo" type="email" maxlength="100"
                   value="{{ old('correo', $huesped['correo'] ?? '') }}">
            <p><small>Es obligatorio para que el huésped pueda reservar en línea y recibir el comprobante.</small></p>

            <p>
                <button class="btn" type="submit">Guardar</button>
                <a class="btn gris" href="{{ route('huespedes.index') }}">Cancelar</a>
            </p>
        </form>
    </div>
@endsection
