@extends('layouts.app')
@section('titulo', 'Reserva ' . $reserva['id_reserva'])

@section('contenido')
    @php
        $dinero = fn ($v) => '$ ' . number_format((float) $v, fmod((float) $v, 1) == 0.0 ? 0 : 2, ',', '.');
        $usuario = auth()->user();
        $cancelada = $reserva['nombre_estado'] === 'Cancelada';
        $puedeHabitaciones = $usuario->tienePermiso('RESERVA_PRESENCIAL_CREAR') && !$cancelada;
        $puedePagos = $usuario->tienePermiso('PAGO_REGISTRAR')
            || $usuario->tienePermiso('DEVOLUCION_REGISTRAR')
            || $usuario->tienePermiso('CUENTA_CONSULTAR');
        $puedeFacturar = $usuario->tienePermiso('FACTURA_GENERAR');
    @endphp

    <h1>Reserva N.º {{ $reserva['id_reserva'] }}</h1>
    <p><a class="btn gris" href="{{ route('reservas.index') }}">← Volver a reservas</a>
        @if ($puedePagos)
            <a class="btn" href="{{ route('pagos.index', $reserva['id_reserva']) }}">Pagos y devoluciones</a>
        @endif
        @if ($puedeFacturar)
            <a class="btn" href="{{ route('facturas.create', $reserva['id_reserva']) }}">Facturación</a>
        @endif
    </p>

    <div class="card">
        <p><strong>Huésped:</strong> {{ $reserva['huesped'] }}
            ({{ $reserva['tipo_documento'] }} {{ $reserva['numero_documento'] }})</p>
        <p><strong>Estancia:</strong> {{ $reserva['fecha_entrada'] }} a {{ $reserva['fecha_salida'] }}
            ({{ $reserva['noches'] }} {{ (int) $reserva['noches'] === 1 ? 'noche' : 'noches' }})</p>
        <p><strong>Canal:</strong> {{ $reserva['nombre_canal'] }}
            @if ($reserva['trabajador']) — registrada por {{ $reserva['trabajador'] }} @endif
            — el {{ $reserva['fecha_reserva'] }}</p>
        <p><strong>Estado:</strong> {{ $reserva['nombre_estado'] }}</p>

        @if ($usuario->tienePermiso('RESERVA_ESTADO_CAMBIAR'))
            <form method="POST" action="{{ route('reservas.estado', $reserva['id_reserva']) }}">
                @csrf
                @method('PATCH')
                <label for="estado">Cambiar estado</label>
                <select id="estado" name="estado" class="corto">
                    @foreach ($estados as $estado)
                        <option value="{{ $estado }}" @selected($estado === $reserva['nombre_estado'])>{{ $estado }}</option>
                    @endforeach
                </select>
                <button class="btn" type="submit"
                        onclick="return confirm('¿Cambiar el estado de la reserva?');">Cambiar</button>
            </form>
            @if ($cancelada)
                <p><small>Una reserva cancelada no puede reactivarse.</small></p>
            @endif
        @endif
    </div>

    <h2>Habitaciones</h2>
    <table>
        <thead>
        <tr><th>Habitación</th><th>Tipo</th><th>Personas</th><th>Precio por noche</th><th>Noches</th><th>Subtotal</th>
            @if ($puedeHabitaciones && count($habitaciones) > 1)<th>Acciones</th>@endif</tr>
        </thead>
        <tbody>
        @forelse ($habitaciones as $h)
            <tr>
                <td>{{ $h['numero_habitacion'] }} <small>(Torre {{ $h['torre'] }}, piso {{ $h['piso'] }})</small></td>
                <td>{{ $h['tipo_habitacion'] }}</td>
                <td>{{ $h['cantidad_personas'] }}</td>
                <td>{{ $dinero($h['precio_noche']) }}</td>
                <td>{{ $h['cantidad_noches'] }}</td>
                <td>{{ $dinero($h['subtotal']) }}</td>
                @if ($puedeHabitaciones && count($habitaciones) > 1)
                    <td class="acciones">
                        <form class="en-linea" method="POST"
                              action="{{ route('reservas.habitaciones.quitar', [$reserva['id_reserva'], $h['id_detalle_reserva']]) }}"
                              onsubmit="return confirm('¿Quitar esta habitación de la reserva?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn rojo" type="submit">Quitar</button>
                        </form>
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="6">Esta reserva no tiene habitaciones.</td></tr>
        @endforelse
        </tbody>
    </table>

    @if ($puedeHabitaciones)
        <div class="card">
            <h3>Agregar otra habitación</h3>
            @if (count($disponibles) === 0)
                <p>No hay más habitaciones disponibles en esas fechas.</p>
            @else
                <form method="POST" action="{{ route('reservas.habitaciones.agregar', $reserva['id_reserva']) }}">
                    @csrf
                    <label for="id_habitacion">Habitación</label>
                    <select id="id_habitacion" name="id_habitacion">
                        <option value="">Seleccione una habitación</option>
                        @foreach ($disponibles as $d)
                            <option value="{{ $d['id_habitacion'] }}" @selected((int) old('id_habitacion') === (int) $d['id_habitacion'])>
                                {{ $d['numero_habitacion'] }} - {{ $d['tipo_habitacion'] }}
                                ({{ $d['capacidad_min'] }} a {{ $d['capacidad_max'] }} personas)
                            </option>
                        @endforeach
                    </select>

                    <label for="personas">Cantidad de personas</label>
                    <input id="personas" name="personas" type="number" min="1" max="255" class="corto"
                           value="{{ old('personas') }}">

                    <p><button class="btn" type="submit">Agregar</button></p>
                </form>
            @endif
        </div>
    @endif

    @if ($cuenta)
        <h2>Estado de cuenta</h2>
        <table>
            <tbody>
            <tr><th>Habitaciones</th><td>{{ $dinero($cuenta['total_habitaciones']) }}</td></tr>
            <tr><th>Servicios</th><td>{{ $dinero($cuenta['total_servicios']) }}</td></tr>
            <tr><th>Total de la cuenta</th><td>{{ $dinero($cuenta['total_cuenta']) }}</td></tr>
            <tr><th>Pagado</th><td>{{ $dinero($cuenta['total_pagado']) }}</td></tr>
            <tr><th>Devuelto</th><td>{{ $dinero($cuenta['total_devuelto']) }}</td></tr>
            <tr><th>Saldo pendiente</th><td><strong>{{ $dinero($cuenta['saldo_pendiente']) }}</strong></td></tr>
            </tbody>
        </table>
    @endif

    @if ($online || count($comprobantes) > 0)
        <h2>Reserva en línea</h2>
        @if ($online)
            <p>Referencia externa: {{ $online['referencia_externa'] ?? '—' }} — correo de confirmación:
                {{ $online['correo_confirmacion'] }} — registrada el {{ $online['fecha_registro'] }}</p>
        @endif
        @if (count($comprobantes) > 0)
            <table>
                <thead><tr><th>Comprobante enviado a</th><th>Estado</th><th>Fecha de envío</th></tr></thead>
                <tbody>
                @foreach ($comprobantes as $c)
                    <tr>
                        <td>{{ $c['correo_destino'] }}</td>
                        <td>{{ $c['estado_envio'] }}</td>
                        <td>{{ $c['fecha_envio'] ?? '—' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    @endif
@endsection
