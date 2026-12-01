@extends('layouts.app')

@section('titulo', 'Roles')

@section('contenido')
    <h1>Roles y permisos</h1>

    <p><a class="btn" href="{{ route('roles.create') }}">+ Nuevo rol</a></p>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Tipo de actor</th>
                <th>Nivel de acceso</th>
                <th>Permisos</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($roles as $rol)
                <tr>
                    <td>{{ $rol['codigo'] }}</td>
                    <td>{{ $rol['nombre_rol'] }}</td>
                    <td>{{ $rol['tipo_actor'] }}</td>
                    <td>{{ $rol['nivel_acceso'] }}</td>
                    <td>{{ $rol['permisos_count'] }}</td>
                    <td>{{ $rol['activo'] ? 'Activo' : 'Inactivo' }}</td>
                    <td class="acciones">
                        <a class="btn gris" href="{{ route('roles.edit', $rol['id_rol']) }}">Editar</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No hay roles registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
