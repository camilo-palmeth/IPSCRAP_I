@extends('layouts.app')
@section('titulo', 'Reservas')

@section('contenido')
    @php
        $dinero = fn ($v) => '$ ' . number_format((float) $v, fmod((float) $v, 1) == 0.0 ? 0 : 2, ',', '.');
    @endphp

    <h1>Reservas</h1>
    @if (auth()->user()->tienePermiso('RESERVA_PRESENCIAL_CREAR'))
        <p><a class="btn" href="{{ route('reservas.create') }}">+ Nueva reserva</a></p>
    @endif

    <form method="GET" action="{{ route('reservas.index') }}" class="card">
        <label for="estado">Estado</label>
        <select id="estado" name="estado" class="corto">
            <option value="">Todos</option>
            @foreach ($estados as $estado)
                <option value="{{ $estado }}" @selected($estadoSeleccionado === $estado)>{{ $estado }}</option>
            @endforeach
        </select>

        <label for="q">Buscar por número de reserva, documento o nombre</label>
        <input id="q" name="q" maxlength="100" class="corto" value="{{ $busqueda }}">

        <p>
            <button class="btn" type="submit">Filtrar</button>
            @if ($estadoSeleccionado !== '' || $busqueda !== '')
                <a class="btn gris" href="{{ route('reservas.index') }}">Quitar filtros</a>
            @endif
        </p>
    </form>

    <table>
        <thead>
        <tr><th>N.º</th><th>Huésped</th><th>Entrada</th><th>Salida</th><th>Hab.</th><th>Estado</th><th>Canal</th>
            <th>Total</th><th>Saldo</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @forelse ($reservas as $r)
            <tr>
                <td>{{ $r['id_reserva'] }}</td>
                <td>{{ $r['huesped'] }}<br><small>{{ $r['tipo_documento'] }} {{ $r['numero_documento'] }}</small></td>
                <td>{{ $r['fecha_entrada'] }}</td>
                <td>{{ $r['fecha_salida'] }}</td>
                <td>{{ $r['habitaciones'] }}</td>
                <td>{{ $r['nombre_estado'] }}</td>
                <td>{{ $r['nombre_canal'] }}</td>
                <td>{{ $dinero($r['total_cuenta']) }}</td>
                <td>{{ $dinero($r['saldo_pendiente']) }}</td>
                <td class="acciones"><a class="btn gris" href="{{ route('reservas.show', $r['id_reserva']) }}">Ver</a></td>
            </tr>
        @empty
            <tr><td colspan="10">No se encontraron reservas.</td></tr>
        @endforelse
        </tbody>
    </table>

    @if (count($reservas) >= \App\Repositories\ReservaRepository::LIMITE_LISTADO)
        <p><small>Se muestran las primeras {{ \App\Repositories\ReservaRepository::LIMITE_LISTADO }} reservas: afina los filtros para ver otras.</small></p>
    @endif
@endsection
