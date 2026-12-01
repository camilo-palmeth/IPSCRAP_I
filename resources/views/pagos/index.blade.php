@extends('layouts.app')
@section('titulo', 'Pagos de la reserva ' . $reserva['id_reserva'])

@section('contenido')
    @php
        $dinero = fn ($v) => '$ ' . number_format((float) $v, fmod((float) $v, 1) == 0.0 ? 0 : 2, ',', '.');
        $usuario = auth()->user();
        $puedePagar = $usuario->tienePermiso('PAGO_REGISTRAR');
        $puedeDevolver = $usuario->tienePermiso('DEVOLUCION_REGISTRAR');
        $saldo = $cuenta ? (float) $cuenta['saldo_pendiente'] : 0.0;
    @endphp

    <h1>Pagos de la reserva N.º {{ $reserva['id_reserva'] }}</h1>
    <p><a class="btn gris" href="{{ route('reservas.show', $reserva['id_reserva']) }}">← Volver a la reserva</a></p>
    <p>{{ $reserva['huesped'] }} — {{ $reserva['nombre_estado'] }}</p>

    @if ($cuenta)
        <table>
            <tbody>
            <tr><th>Total de la cuenta</th><td>{{ $dinero($cuenta['total_cuenta']) }}</td></tr>
            <tr><th>Pagado</th><td>{{ $dinero($cuenta['total_pagado']) }}</td></tr>
            <tr><th>Devuelto</th><td>{{ $dinero($cuenta['total_devuelto']) }}</td></tr>
            <tr><th>Saldo pendiente</th><td><strong>{{ $dinero($cuenta['saldo_pendiente']) }}</strong></td></tr>
            </tbody>
        </table>
    @endif

    <h2>Pagos</h2>
    <table>
        <thead>
        <tr><th>Fecha</th><th>Concepto</th><th>Método</th><th>Valor</th><th>Referencia</th></tr>
        </thead>
        <tbody>
        @forelse ($pagos as $p)
            <tr>
                <td>{{ $p['fecha_pago'] }}</td>
                <td>{{ $p['nombre_concepto'] }}</td>
                <td>{{ $p['nombre_metodo'] }}</td>
                <td>{{ $dinero($p['valor']) }}</td>
                <td>{{ $p['referencia'] }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Esta reserva no tiene pagos registrados.</td></tr>
        @endforelse
        </tbody>
    </table>

    @if ($puedePagar)
        <div class="card">
            <h3>Recibir abono</h3>
            <form method="POST" action="{{ route('pagos.store', $reserva['id_reserva']) }}">
                @csrf
                <label for="id_concepto_pago">Concepto</label>
                <select id="id_concepto_pago" name="id_concepto_pago">
                    <option value="">Seleccione un concepto</option>
                    @foreach ($conceptos as $c)
                        <option value="{{ $c['id_concepto_pago'] }}" @selected((int) old('id_concepto_pago') === (int) $c['id_concepto_pago'])>
                            {{ $c['nombre_concepto'] }}
                        </option>
                    @endforeach
                </select>

                <label for="id_metodo_pago">Método de pago</label>
                <select id="id_metodo_pago" name="id_metodo_pago">
                    <option value="">Seleccione un método</option>
                    @foreach ($metodos as $m)
                        <option value="{{ $m['id_metodo_pago'] }}" @selected((int) old('id_metodo_pago') === (int) $m['id_metodo_pago'])>
                            {{ $m['nombre_metodo'] }}
                        </option>
                    @endforeach
                </select>

                <label for="valor">Valor</label>
                <input id="valor" name="valor" type="number" min="0.01" step="0.01" class="corto"
                       value="{{ old('valor', $saldo > 0 ? number_format($saldo, 2, '.', '') : '') }}">
                <p><small>No puede superar el saldo pendiente.</small></p>

                <label for="referencia">Referencia (opcional)</label>
                <input id="referencia" name="referencia" maxlength="100" value="{{ old('referencia') }}">

                <p><button class="btn" type="submit">Recibir abono</button></p>
            </form>
        </div>
    @endif

    <h2>Devoluciones</h2>
    <table>
        <thead>
        <tr><th>Fecha</th><th>Método</th><th>Valor</th><th>Motivo</th></tr>
        </thead>
        <tbody>
        @forelse ($devoluciones as $d)
            <tr>
                <td>{{ $d['fecha_devolucion'] }}</td>
                <td>{{ $d['nombre_metodo'] }}</td>
                <td>{{ $dinero($d['valor_devolucion']) }}</td>
                <td>{{ $d['motivo'] }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Esta reserva no tiene devoluciones registradas.</td></tr>
        @endforelse
        </tbody>
    </table>

    @if ($puedeDevolver)
        <div class="card">
            <h3>Registrar una devolución</h3>
            @if (!$reserva['devolucion_vigente'])
                <p>Ya no se admiten devoluciones: solo se permiten durante las 48 horas siguientes a la creación de la
                    reserva (hasta el {{ $reserva['limite_devolucion'] }}).</p>
            @else
                <form method="POST" action="{{ route('devoluciones.store', $reserva['id_reserva']) }}">
                    @csrf
                    <label for="id_metodo_devolucion">Método de pago</label>
                    <select id="id_metodo_devolucion" name="id_metodo_devolucion">
                        <option value="">Seleccione un método</option>
                        @foreach ($metodos as $m)
                            <option value="{{ $m['id_metodo_pago'] }}" @selected((int) old('id_metodo_devolucion') === (int) $m['id_metodo_pago'])>
                                {{ $m['nombre_metodo'] }}
                            </option>
                        @endforeach
                    </select>

                    <label for="valor_devolucion">Valor a devolver</label>
                    <input id="valor_devolucion" name="valor_devolucion" type="number" min="0.01" step="0.01"
                           class="corto" value="{{ old('valor_devolucion') }}">
                    <p><small>No puede superar lo pagado. Se permite hasta el {{ $reserva['limite_devolucion'] }}.</small></p>

                    <label for="motivo">Motivo</label>
                    <input id="motivo" name="motivo" maxlength="255" value="{{ old('motivo') }}">

                    <p><button class="btn rojo" type="submit"
                               onclick="return confirm('Las devoluciones no se pueden modificar ni eliminar. ¿Registrarla?');">Registrar devolución</button></p>
                </form>
            @endif
        </div>
    @endif
@endsection
