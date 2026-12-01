@extends('layouts.app')
@section('titulo', 'Temporadas')

@section('contenido')
    <h1>Temporadas</h1>
    <p><a class="btn" href="{{ route('temporadas.create') }}">+ Nueva temporada</a></p>
    <table>
        <thead>
        <tr><th>Temporada</th><th>Desde</th><th>Hasta</th><th>Tarifas</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @forelse ($temporadas as $temporada)
            <tr>
                <td>{{ $temporada['nombre_temporada'] }}</td>
                <td>{{ $temporada['fecha_inicio'] }}</td>
                <td>{{ $temporada['fecha_fin'] }}</td>
                <td>
                    <a href="{{ route('tarifas.index', ['temporada' => $temporada['id_temporada']]) }}">
                        {{ $temporada['tarifas_count'] }}
                    </a>
                </td>
                <td class="acciones">
                    <a class="btn gris" href="{{ route('temporadas.edit', $temporada['id_temporada']) }}">Editar</a>
                    <form class="en-linea" method="POST"
                          action="{{ route('temporadas.destroy', $temporada['id_temporada']) }}"
                          onsubmit="return confirm('¿Eliminar esta temporada?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn rojo" type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No hay temporadas registradas.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
