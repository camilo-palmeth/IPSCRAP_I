@extends('layouts.app')
@section('titulo', 'Habitaciones')

@section('contenido')
    <h1>Habitaciones</h1>
    <p><a class="btn" href="{{ route('habitaciones.create') }}">+ Nueva habitación</a></p>
    <table>
        <thead>
        <tr>
            <th>Número</th><th>Torre</th><th>Piso</th><th>Tipo</th><th>Capacidad</th>
            <th>Estado actual</th><th>Cambiar estado</th><th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($habitaciones as $h)
            <tr>
                <td>{{ $h['numero_habitacion'] }}</td>
                <td>{{ $h['torre'] }}</td>
                <td>{{ $h['piso'] }}</td>
                <td>{{ $h['tipo_habitacion'] }}</td>
                <td>{{ $h['capacidad_min'] }} a {{ $h['capacidad_max'] }}</td>
                <td>{{ $h['estado_habitacion'] }}</td>
                <td>
                    <form class="en-linea" method="POST" action="{{ route('habitaciones.estado', $h['id_habitacion']) }}">
                        @csrf
                        @method('PATCH')
                        <select name="estado" class="corto">
                            @foreach ($estados as $e)
                                <option value="{{ $e['estado_habitacion'] }}"
                                    @selected($e['estado_habitacion'] === $h['estado_habitacion'])>
                                    {{ $e['estado_habitacion'] }}
                                </option>
                            @endforeach
                        </select>
                        <button class="btn gris" type="submit">Cambiar</button>
                    </form>
                </td>
                <td class="acciones">
                    <a class="btn gris" href="{{ route('habitaciones.edit', $h['id_habitacion']) }}">Editar</a>
                    <form class="en-linea" method="POST"
                          action="{{ route('habitaciones.destroy', $h['id_habitacion']) }}"
                          onsubmit="return confirm('¿Eliminar la habitación {{ $h['numero_habitacion'] }}?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn rojo" type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8">No hay habitaciones registradas.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
