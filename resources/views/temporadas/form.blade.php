@extends('layouts.app')
@section('titulo', $temporada ? 'Editar temporada' : 'Nueva temporada')

@section('contenido')
    <h1>{{ $temporada ? 'Editar temporada' : 'Nueva temporada' }}</h1>
    <div class="card">
        <form method="POST"
              action="{{ $temporada ? route('temporadas.update', $temporada['id_temporada']) : route('temporadas.store') }}">
            @csrf
            @if ($temporada) @method('PUT') @endif

            <label for="nombre_temporada">Nombre de la temporada</label>
            <input id="nombre_temporada" name="nombre_temporada" maxlength="50"
                   value="{{ old('nombre_temporada', $temporada['nombre_temporada'] ?? '') }}">

            <label for="fecha_inicio">Fecha de inicio</label>
            <input id="fecha_inicio" name="fecha_inicio" type="date" class="corto"
                   value="{{ old('fecha_inicio', $temporada['fecha_inicio'] ?? '') }}">

            <label for="fecha_fin">Fecha de fin</label>
            <input id="fecha_fin" name="fecha_fin" type="date" class="corto"
                   value="{{ old('fecha_fin', $temporada['fecha_fin'] ?? '') }}">

            <p><small>Las fechas no pueden cruzarse con las de otra temporada.</small></p>

            <p>
                <button class="btn" type="submit">Guardar</button>
                <a class="btn gris" href="{{ route('temporadas.index') }}">Cancelar</a>
            </p>
        </form>
    </div>
@endsection
