@extends('layouts.app')
@section('titulo', 'Servicios de la reserva ' . $reserva['id_reserva'])

@section('contenido')
    @php
        $dinero = fn ($v) => '$ ' . number_format((float) $v, fmod((float) $v, 1) == 0.0 ? 0 : 2, ',', '.');
        $puedeCargar = auth()->user()->tienePermiso('SERVICIO_CONSUMO_CREAR');
        $cancelada = $reserva['nombre_estado'] === 'Cancelada';
    @endphp

    <h1>Servicios de la reserva N.º {{ $reserva['id_reserva'] }}</h1>
    <p><a class="btn gris" href="{{ route('reservas.show', $reserva['id_reserva']) }}">← Volver a la reserva</a></p>
    <p>{{ $reserva['huesped'] }} — {{ $reserva['fecha_entrada'] }} a {{ $reserva['fecha_salida'] }}
        — {{ $reserva['nombre_estado'] }}</p>

    <table>
        <thead>
        <tr><th>Fecha</th><th>Servicio</th><th>Cantidad</th><th>Precio unitario</th><th>Subtotal</th>
            @if ($puedeCargar)<th>Acciones</th>@endif</tr>
        </thead>
        <tbody>
        @forelse ($consumos as $c)
            <tr>
                <td>{{ $c['fecha_consumo'] }}</td>
                <td>{{ $c['nombre_servicio'] }}</td>
                <td>{{ $c['cantidad'] }}</td>
                <td>{{ $dinero($c['precio_unitario']) }}</td>
                <td>{{ $dinero($c['subtotal']) }}</td>
                @if ($puedeCargar)
                    <td class="acciones">
                        <form class="en-linea" method="POST"
                              action="{{ route('consumos.destroy', [$reserva['id_reserva'], $c['id_consumo']]) }}"
                              onsubmit="return confirm('¿Eliminar este consumo?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn rojo" type="submit">Eliminar</button>
                        </form>
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="{{ $puedeCargar ? 6 : 5 }}">Esta reserva no tiene servicios cargados.</td></tr>
        @endforelse
        </tbody>
        @if (count($consumos) > 0)
            <tfoot>
            <tr><th colspan="4">Total de servicios</th><th>{{ $dinero($total) }}</th>@if ($puedeCargar)<th></th>@endif</tr>
            </tfoot>
        @endif
    </table>

    @if ($puedeCargar && !$cancelada)
        <div class="card">
            <h3>Cargar un servicio</h3>
            @if (count($servicios) === 0)
                <p>No hay servicios activos con tarifa vigente hoy. Crea la tarifa en «Tarifas de servicios».</p>
            @else
                <form method="POST" action="{{ route('consumos.store', $reserva['id_reserva']) }}">
                    @csrf
                    <label for="id_servicio">Servicio</label>
                    <select id="id_servicio" name="id_servicio">
                        <option value="">Seleccione un servicio</option>
                        @foreach ($servicios as $s)
                            <option value="{{ $s['id_servicio'] }}" @selected((int) old('id_servicio') === (int) $s['id_servicio'])>
                                {{ $s['nombre_servicio'] }} — {{ $dinero($s['precio_servicio']) }}
                            </option>
                        @endforeach
                    </select>

                    <label for="cantidad">Cantidad</label>
                    <input id="cantidad" name="cantidad" type="number" min="1" max="9999" class="corto"
                           value="{{ old('cantidad', 1) }}">

                    <p><button class="btn" type="submit">Cargar</button></p>
                </form>
            @endif
        </div>
    @endif
@endsection
