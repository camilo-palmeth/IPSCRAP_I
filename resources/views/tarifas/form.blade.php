@extends('layouts.app')
@section('titulo', $tarifa ? 'Editar tarifa' : 'Nueva tarifa')

@section('contenido')
    @php
        $tipoActual = (int) old('id_tipo_habitacion', $tarifa['id_tipo_habitacion'] ?? 0);
        $temporadaActual = (int) old('id_temporada', $tarifa['id_temporada'] ?? 0);
    @endphp

    <h1>{{ $tarifa ? 'Editar tarifa' : 'Nueva tarifa' }}</h1>
    <div class="card">
        <form method="POST"
              action="{{ $tarifa ? route('tarifas.update', $tarifa['id_tarifa']) : route('tarifas.store') }}">
            @csrf
            @if ($tarifa) @method('PUT') @endif

            <label for="id_tipo_habitacion">Tipo de habitación</label>
            <select id="id_tipo_habitacion" name="id_tipo_habitacion">
                <option value="">Seleccione un tipo</option>
                @foreach ($tipos as $tipo)
                    <option value="{{ $tipo['id_tipo_habitacion'] }}" @selected($tipoActual === $tipo['id_tipo_habitacion'])>
                        {{ $tipo['tipo_habitacion'] }}
                    </option>
                @endforeach
            </select>

            <label for="id_temporada">Temporada</label>
            <select id="id_temporada" name="id_temporada">
                <option value="">Seleccione una temporada</option>
                @foreach ($temporadas as $temporada)
                    <option value="{{ $temporada['id_temporada'] }}" @selected($temporadaActual === $temporada['id_temporada'])>
                        {{ $temporada['nombre_temporada'] }} ({{ $temporada['fecha_inicio'] }} a {{ $temporada['fecha_fin'] }})
                    </option>
                @endforeach
            </select>

            <label for="cantidad_personas">Cantidad de personas</label>
            <input id="cantidad_personas" name="cantidad_personas" type="number" min="1" max="255" class="corto"
                   value="{{ old('cantidad_personas', $tarifa['cantidad_personas'] ?? '') }}">

          <label for="precio_noche">Precio por noche (sin puntos ni comas, ej. 150000)</label>
<input id="precio_noche" name="precio_noche" type="number" min="1" step="1" class="corto"
       value="{{ old('precio_noche', $tarifa['precio_noche'] ?? '') }}">

            <p>
                <button class="btn" type="submit">Guardar</button>
                <a class="btn gris" href="{{ route('tarifas.index') }}">Cancelar</a>
            </p>
        </form>
    </div>
@endsection
