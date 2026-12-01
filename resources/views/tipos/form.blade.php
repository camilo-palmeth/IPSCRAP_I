@extends('layouts.app')
@section('titulo', $tipo ? 'Editar tipo de habitación' : 'Nuevo tipo de habitación')

@section('contenido')
    <h1>{{ $tipo ? 'Editar tipo de habitación' : 'Nuevo tipo de habitación' }}</h1>
    <div class="card">
        <form method="POST"
              action="{{ $tipo ? route('tipos.update', $tipo['id_tipo_habitacion']) : route('tipos.store') }}">
            @csrf
            @if ($tipo) @method('PUT') @endif

            <label for="tipo_habitacion">Nombre del tipo</label>
            <input id="tipo_habitacion" name="tipo_habitacion" maxlength="30"
                   value="{{ old('tipo_habitacion', $tipo['tipo_habitacion'] ?? '') }}">

            <label for="descripcion">Descripción</label>
            <input id="descripcion" name="descripcion" maxlength="255"
                   value="{{ old('descripcion', $tipo['descripcion'] ?? '') }}">

            <label for="capacidad_min">Capacidad mínima (personas)</label>
            <input id="capacidad_min" name="capacidad_min" type="number" min="1" max="255" class="corto"
                   value="{{ old('capacidad_min', $tipo['capacidad_min'] ?? '') }}">

            <label for="capacidad_max">Capacidad máxima (personas)</label>
            <input id="capacidad_max" name="capacidad_max" type="number" min="1" max="255" class="corto"
                   value="{{ old('capacidad_max', $tipo['capacidad_max'] ?? '') }}">

            <p>
                <button class="btn" type="submit">Guardar</button>
                <a class="btn gris" href="{{ route('tipos.index') }}">Cancelar</a>
            </p>
        </form>
    </div>
@endsection
