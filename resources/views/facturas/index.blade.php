@extends('layouts.app')
@section('titulo', 'Facturas')

@section('contenido')
    @php
        $dinero = fn ($v) => '$ ' . number_format((float) $v, fmod((float) $v, 1) == 0.0 ? 0 : 2, ',', '.');
    @endphp

    <h1>Facturas</h1>

    <form method="GET" action="{{ route('facturas.index') }}">
        <label for="estado">Estado</label>
        <select id="estado" name="estado" class="corto">
            <option value="">Todas</option>
            @foreach ($estados as $e)
                <option value="{{ $e }}" @selected($estadoSeleccionado === $e)>{{ $e }}</option>
            @endforeach
        </select>
        <button class="btn gris" type="submit">Filtrar</button>
    </form>

    <table>
        <thead>
        <tr><th>N.º de factura</th><th>Fecha de emisión</th><th>Reserva</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Entrega</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @forelse ($facturas as $f)
            <tr>
                <td>{{ $f['numero_factura'] }}</td>
                <td>{{ $f['fecha_emision'] }}</td>
                <td>{{ $f['id_reserva'] }}</td>
                <td>{{ $f['nombre_cliente'] }}</td>
                <td>{{ $dinero($f['total']) }}</td>
                <td>{{ $f['estado_factura'] }}</td>
                <td>{{ $f['fecha_entrega'] ?? 'Pendiente' }}</td>
                <td class="acciones">
                    <a class="btn gris" href="{{ route('facturas.show', $f['id_factura']) }}">Ver</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="8">No hay facturas registradas.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
