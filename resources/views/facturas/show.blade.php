@extends('layouts.app')
@section('titulo', 'Factura ' . $factura['numero_factura'])

@section('contenido')
    @php
        $dinero = fn ($v) => '$ ' . number_format((float) $v, fmod((float) $v, 1) == 0.0 ? 0 : 2, ',', '.');
        $usuario = auth()->user();
        $emitida = $factura['estado_factura'] === 'Emitida';
        $puedeEntregar = $usuario->tienePermiso('FACTURA_GENERAR') && $emitida && $factura['fecha_entrega'] === null;
        $puedeAnular = $usuario->tienePermiso('FACTURA_ANULAR') && $emitida;
    @endphp

    <h1>Factura N.º {{ $factura['numero_factura'] }}</h1>
    <p><a class="btn gris" href="{{ route('facturas.index') }}">← Volver a facturas</a></p>

    <div class="card">
        <p><strong>Estado:</strong> {{ $factura['estado_factura'] }}</p>
        <p><strong>Fecha de emisión:</strong> {{ $factura['fecha_emision'] }}</p>
        <p><strong>Reserva:</strong> N.º {{ $factura['id_reserva'] }}</p>
        <p><strong>Cliente:</strong> {{ $factura['nombre_cliente'] }}
            ({{ $factura['tipo_documento_cliente'] }} {{ $factura['numero_documento_cliente'] }})</p>
        <p><strong>Correo:</strong> {{ $factura['correo_cliente'] ?? '—' }}</p>
        <p><strong>Entrega:</strong> {{ $factura['fecha_entrega'] ?? 'Pendiente' }}</p>

        @unless ($emitida)
            <p><small>Esta factura está anulada.</small></p>
        @endunless
    </div>

    <h2>Detalle</h2>
    <table>
        <thead>
        <tr><th>Descripción</th><th>Cantidad</th><th>Precio unitario</th><th>Subtotal</th></tr>
        </thead>
        <tbody>
        @forelse ($detalle as $d)
            <tr>
                <td>{{ $d['descripcion'] }}</td>
                <td>{{ $d['cantidad'] }}</td>
                <td>{{ $dinero($d['precio_unitario']) }}</td>
                <td>{{ $dinero($d['subtotal']) }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Esta factura no tiene líneas de detalle.</td></tr>
        @endforelse
        </tbody>
    </table>

    <table>
        <tbody>
        <tr><th>Subtotal</th><td>{{ $dinero($factura['subtotal']) }}</td></tr>
        <tr><th>Impuestos</th><td>{{ $dinero($factura['impuestos']) }}</td></tr>
        <tr><th>Total</th><td><strong>{{ $dinero($factura['total']) }}</strong></td></tr>
        </tbody>
    </table>

    @if ($puedeEntregar || $puedeAnular)
        <div class="card">
            @if ($puedeEntregar)
                <form class="en-linea" method="POST" action="{{ route('facturas.entrega', $factura['id_factura']) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn" type="submit"
                            onclick="return confirm('¿Registrar que la factura fue entregada al cliente?');">Registrar entrega</button>
                </form>
            @endif

            @if ($puedeAnular)
                <form class="en-linea" method="POST" action="{{ route('facturas.anular', $factura['id_factura']) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn rojo" type="submit"
                            onclick="return confirm('Una factura anulada no se puede reactivar. ¿Anularla?');">Anular factura</button>
                </form>
            @endif
        </div>
    @endif
@endsection
