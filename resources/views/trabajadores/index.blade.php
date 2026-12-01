@extends('layouts.app')
@section('titulo', 'Trabajadores')

@section('contenido')
    <h1>Trabajadores</h1>
    <p><a class="btn" href="{{ route('trabajadores.create') }}">+ Nuevo trabajador</a></p>
    <table>
        <thead>
        <tr><th>Usuario</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @forelse ($trabajadores as $t)
            <tr>
                <td>{{ $t['nombre_usuario'] }}</td>
                <td>{{ $t['nombres'] }} {{ $t['apellidos'] }}</td>
                <td>{{ $t['correo'] }}</td>
                <td>{{ $t['nombre_rol'] }}</td>
                <td>{{ $t['activo'] ? 'Activo' : 'Inactivo' }}</td>
                <td class="acciones">
                    <a class="btn gris" href="{{ route('trabajadores.edit', $t['id_trabajador']) }}">Editar</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">No hay trabajadores registrados.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
