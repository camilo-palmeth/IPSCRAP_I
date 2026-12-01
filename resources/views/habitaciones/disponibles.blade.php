@extends('layouts.app')
@section('titulo', 'Disponibilidad de habitaciones')

@section('contenido')
    <h1>Disponibilidad de habitaciones</h1>
    <div class="card">
        <form method="GET" action="{{ route('habitaciones.disponibles') }}">
            <label for="fecha_entrada">Fecha de entrada</label>
            <input id="fecha_entrada" name="fecha_entrada" type="date" class="corto"
                   value="{{ request('fecha_entrada') }}">

            <label for="fecha_salida">Fecha de salida</label>
            <input id="fecha_salida" name="fecha_salida" type="date" class="corto"
                   value="{{ request('fecha_salida') }}">

            <label for="personas">Número de personas (opcional)</label>
            <input id="personas" name="personas" type="number" min="1" class="corto"
                   value="{{ request('personas') }}">

            <p><button class="btn" type="submit">Buscar</button></p>
        </form>
    </div>

    @if ($resultados !== null)
        <h2>{{ count($resultados) }} habitación(es) disponible(s)</h2>
        <table>
            <thead>
            <tr><th>Número</th><th>Torre</th><th>Piso</th><th>Tipo</th><th>Capacidad</th><th>Estado</th></tr>
            </thead>
            <tbody>
            @forelse ($resultados as $h)
                <tr>
                    <td>{{ $h['numero_habitacion'] }}</td>
                    <td>{{ $h['torre'] }}</td>
                    <td>{{ $h['piso'] }}</td>
                    <td>{{ $h['tipo_habitacion'] }}</td>
                    <td>{{ $h['capacidad_min'] }} a {{ $h['capacidad_max'] }}</td>
                    <td>{{ $h['estado_habitacion'] }}</td>
                </tr>
            @empty
                <tr><td colspan="6">No hay habitaciones libres para esas fechas.</td></tr>
            @endforelse
            </tbody>
        </table>
    @endif
@endsection
