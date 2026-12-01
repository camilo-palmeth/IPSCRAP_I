@extends('layouts.app')
@section('titulo', 'Servicios')

@section('contenido')
    <h1>Servicios</h1>
    <p><a class="btn" href="{{ route('servicios.create') }}">+ Nuevo servicio</a></p>
    <table>
        <thead>
        <tr><th>Servicio</th><th>Descripción</th><th>Estado</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @forelse ($servicios as $servicio)
            <tr>
                <td>{{ $servicio['nombre_servicio'] }}</td>
                <td>{{ $servicio['descripcion_servicio'] }}</td>
                <td>{{ $servicio['estado'] ? 'Activo' : 'Inactivo' }}</td>
                <td class="acciones">
                    <a class="btn gris" href="{{ route('servicios.edit', $servicio['id_servicio']) }}">Editar</a>
                    <form class="en-linea" method="POST"
                          action="{{ route('servicios.destroy', $servicio['id_servicio']) }}"
                          onsubmit="return confirm('¿Eliminar este servicio?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn rojo" type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">No hay servicios registrados.</td></tr>
        @endforelse
        </tbody>
    </table>
    <p><small>Si un servicio ya tiene tarifas o consumos no se puede eliminar: desactívalo desde Editar.</small></p>
@endsection
