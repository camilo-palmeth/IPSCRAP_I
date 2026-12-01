@extends('layouts.app')
@section('titulo', 'Tipos de habitación')

@section('contenido')
    <h1>Tipos de habitación</h1>
    <p><a class="btn" href="{{ route('tipos.create') }}">+ Nuevo tipo</a></p>
    <table>
        <thead>
        <tr><th>ID</th><th>Tipo</th><th>Descripción</th><th>Capacidad</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @forelse ($tipos as $tipo)
            <tr>
                <td>{{ $tipo['id_tipo_habitacion'] }}</td>
                <td>{{ $tipo['tipo_habitacion'] }}</td>
                <td>{{ $tipo['descripcion'] }}</td>
                <td>{{ $tipo['capacidad_min'] }} a {{ $tipo['capacidad_max'] }} personas</td>
                <td class="acciones">
                    <a class="btn gris" href="{{ route('tipos.edit', $tipo['id_tipo_habitacion']) }}">Editar</a>
                    <form class="en-linea" method="POST"
                          action="{{ route('tipos.destroy', $tipo['id_tipo_habitacion']) }}"
                          onsubmit="return confirm('¿Eliminar este tipo de habitación?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn rojo" type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No hay tipos registrados.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
