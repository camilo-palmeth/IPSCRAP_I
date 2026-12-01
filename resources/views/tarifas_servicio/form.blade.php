@extends('layouts.app')
@section('titulo', $tarifa ? 'Editar tarifa de servicio' : 'Nueva tarifa de servicio')

@section('contenido')
    @php
        $servicioActual = (int) old('id_servicio', $tarifa['id_servicio'] ?? 0);
        $temporadaActual = (int) old('id_temporada', $tarifa['id_temporada'] ?? 0);
    @endphp

    <h1>{{ $tarifa ? 'Editar tarifa de servicio' : 'Nueva tarifa de servicio' }}</h1>
    <div class="card">
        <form method="POST"
              action="{{ $tarifa ? route('tarifas_servicio.update', $tarifa['id_tarifa_servicio']) : route('tarifas_servicio.store') }}">
            @csrf
            @if ($tarifa) @method('PUT') @endif

            <label for="id_servicio">Servicio</label>
            <select id="id_servicio" name="id_servicio">
                <option value="">Seleccione un servicio</option>
                @foreach ($servicios as $servicio)
                    <option value="{{ $servicio['id_servicio'] }}" @selected($servicioActual === $servicio['id_servicio'])>
                        {{ $servicio['nombre_servicio'] }}{{ $servicio['estado'] ? '' : ' (inactivo)' }}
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

            <label for="precio_servicio">Precio del servicio</label>
            <input id="precio_servicio" name="precio_servicio" type="number" min="0.01" step="0.01" class="corto"
                   value="{{ old('precio_servicio', $tarifa['precio_servicio'] ?? '') }}">

            <p>
                <button class="btn" type="submit">Guardar</button>
                <a class="btn gris" href="{{ route('tarifas_servicio.index') }}">Cancelar</a>
            </p>
        </form>
    </div>
@endsection
