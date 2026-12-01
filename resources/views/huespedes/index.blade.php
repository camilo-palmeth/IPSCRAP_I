@extends('layouts.app')
@section('titulo', 'Huéspedes')

@section('contenido')
    @php $puedeGestionar = auth()->user()->tienePermiso('HUESPED_GESTIONAR'); @endphp

    <h1>Huéspedes</h1>
    @if ($puedeGestionar)
        <p><a class="btn" href="{{ route('huespedes.create') }}">+ Nuevo huésped</a></p>
    @endif

    <form method="GET" action="{{ route('huespedes.index') }}" class="card">
        <label for="q">Buscar por documento, nombre o correo</label>
        <input id="q" name="q" maxlength="100" class="corto" value="{{ $busqueda }}">
        <button class="btn" type="submit">Buscar</button>
        @if ($busqueda !== '')
            <a class="btn gris" href="{{ route('huespedes.index') }}">Quitar filtro</a>
        @endif
    </form>

    <table>
        <thead>
        <tr><th>Documento</th><th>Nombre</th><th>Teléfono</th><th>Correo</th><th>Cuenta web</th>
            @if ($puedeGestionar)<th>Acciones</th>@endif</tr>
        </thead>
        <tbody>
        @forelse ($huespedes as $h)
            <tr>
                <td>{{ $h['tipo_documento'] }} {{ $h['numero_documento'] }}</td>
                <td>{{ $h['nombres'] }} {{ $h['apellidos'] }}</td>
                <td>{{ $h['telefono'] }}</td>
                <td>{{ $h['correo'] }}</td>
                <td>{{ $h['cuenta_activa'] === null ? 'Sin cuenta' : ($h['cuenta_activa'] ? 'Activa' : 'Inactiva') }}</td>
                @if ($puedeGestionar)
                    <td class="acciones">
                        @if ($h['tipo_documento'] === 'ANON')
                            Datos anonimizados
                        @else
                            <a class="btn gris" href="{{ route('huespedes.edit', $h['id_huesped']) }}">Editar</a>
                            <a class="btn gris" href="{{ route('huespedes.cuenta', $h['id_huesped']) }}">Cuenta</a>
                        @endif
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="{{ $puedeGestionar ? 6 : 5 }}">No se encontraron huéspedes.</td></tr>
        @endforelse
        </tbody>
    </table>

    @if (count($huespedes) >= \App\Repositories\HuespedRepository::LIMITE_LISTADO)
        <p><small>Se muestran los primeros {{ \App\Repositories\HuespedRepository::LIMITE_LISTADO }} resultados: afina la búsqueda para ver otros.</small></p>
    @endif
@endsection
