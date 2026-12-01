@extends('layouts.app')
@section('titulo', $servicio ? 'Editar servicio' : 'Nuevo servicio')

@section('contenido')
    @php $activo = old('estado', $servicio['estado'] ?? true); @endphp

    <h1>{{ $servicio ? 'Editar servicio' : 'Nuevo servicio' }}</h1>
    <div class="card">
        <form method="POST"
              action="{{ $servicio ? route('servicios.update', $servicio['id_servicio']) : route('servicios.store') }}">
            @csrf
            @if ($servicio) @method('PUT') @endif

            <label for="nombre_servicio">Nombre del servicio</label>
            <input id="nombre_servicio" name="nombre_servicio" maxlength="80"
                   value="{{ old('nombre_servicio', $servicio['nombre_servicio'] ?? '') }}">

            <label for="descripcion_servicio">Descripción (opcional)</label>
            <input id="descripcion_servicio" name="descripcion_servicio" maxlength="255"
                   value="{{ old('descripcion_servicio', $servicio['descripcion_servicio'] ?? '') }}">

            <label>
                <input type="hidden" name="estado" value="0">
                <input type="checkbox" name="estado" value="1" style="width:auto" @checked($activo)>
                Servicio activo
            </label>

            <p>
                <button class="btn" type="submit">Guardar</button>
                <a class="btn gris" href="{{ route('servicios.index') }}">Cancelar</a>
            </p>
        </form>
    </div>
@endsection
