@extends('layouts.app')
@section('titulo', 'Facturar la reserva ' . $reserva['id_reserva'])

@section('contenido')
    @php
        $dinero = fn ($v) => '$ ' . number_format((float) $v, fmod((float) $v, 1) == 0.0 ? 0 : 2, ',', '.');
    @endphp

    <h1>Facturar la reserva N.º {{ $reserva['id_reserva'] }}</h1>
    <p><a class="btn gris" href="{{ route('reservas.show', $reserva['id_reserva']) }}">← Volver a la reserva</a></p>
    <p>{{ $reserva['huesped'] }} — {{ $reserva['nombre_estado'] }}</p>

    @if ($cuenta)
        <table>
            <tbody>
            <tr><th>Habitaciones</th><td>{{ $dinero($cuenta['total_habitaciones']) }}</td></tr>
            <tr><th>Servicios</th><td>{{ $dinero($cuenta['total_servicios']) }}</td></tr>
            <tr><th>Subtotal de la cuenta</th><td>{{ $dinero($cuenta['total_cuenta']) }}</td></tr>
            <tr><th>Pagado</th><td>{{ $dinero($cuenta['total_pagado']) }}</td></tr>
            <tr><th>Devuelto</th><td>{{ $dinero($cuenta['total_devuelto']) }}</td></tr>
            <tr><th>Saldo pendiente</th><td><strong>{{ $dinero($cuenta['saldo_pendiente']) }}</strong></td></tr>
            </tbody>
        </table>
    @endif

    @if ($activa)
        <div class="card">
            <p>Esta reserva ya tiene la factura N.º {{ $activa['numero_factura'] }}.</p>
            <p><a class="btn" href="{{ route('facturas.show', $activa['id_factura']) }}">Ver factura</a></p>
        </div>
    @elseif ($reserva['nombre_estado'] !== 'Check-out')
        <div class="card">
            <p>La factura solo se genera cuando la reserva está en Check-out.</p>
        </div>
    @else
        <div class="card">
            <h3>Generar factura</h3>
            <form method="POST" action="{{ route('facturas.store', $reserva['id_reserva']) }}">
                @csrf
                <label for="numero_factura">Número de factura</label>
                <input id="numero_factura" name="numero_factura" maxlength="30" value="{{ old('numero_factura') }}">

                <label for="impuestos">Impuestos</label>
                <input id="impuestos" name="impuestos" type="number" min="0" step="0.01" class="corto"
                       value="{{ old('impuestos', '0') }}">
                <p><small>La cuenta debe quedar en saldo cero: los pagos netos deben igualar el subtotal más los impuestos.</small></p>

                <p><button class="btn" type="submit"
                           onclick="return confirm('Las facturas no se modifican ni se eliminan, solo se anulan. ¿Generarla?');">Generar factura</button></p>
            </form>
        </div>
    @endif
@endsection
