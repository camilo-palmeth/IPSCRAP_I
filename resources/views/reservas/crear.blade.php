@extends('layouts.app')
@section('titulo', 'Nueva reserva')

@section('contenido')
    <h1>Nueva reserva presencial</h1>

    <div class="card">
        <h2>1. Fechas y personas</h2>
        <form method="GET" action="{{ route('reservas.create') }}">
            <label for="fecha_entrada">Fecha de entrada</label>
            <input id="fecha_entrada" name="fecha_entrada" type="date" class="corto"
                   value="{{ request('fecha_entrada') }}">

            <label for="fecha_salida">Fecha de salida</label>
            <input id="fecha_salida" name="fecha_salida" type="date" class="corto"
                   value="{{ request('fecha_salida') }}">

            <label for="personas">Cantidad de personas</label>
            <input id="personas" name="personas" type="number" min="1" max="255" class="corto"
                   value="{{ request('personas') }}">

            <p><button class="btn" type="submit">Buscar habitaciones disponibles</button></p>
        </form>
    </div>

    @if ($disponibles !== null)
        <div class="card">
            <h2>2. Habitación y huésped</h2>
            <p>Del {{ $busqueda['fecha_entrada'] }} al {{ $busqueda['fecha_salida'] }},
                para {{ $busqueda['personas'] }} {{ (int) $busqueda['personas'] === 1 ? 'persona' : 'personas' }}.</p>

            @if (count($disponibles) === 0)
                <p>No hay habitaciones disponibles para esas fechas y esa cantidad de personas.</p>
            @else
                <form method="POST" action="{{ route('reservas.store') }}">
                    @csrf
                    <input type="hidden" name="fecha_entrada" value="{{ $busqueda['fecha_entrada'] }}">
                    <input type="hidden" name="fecha_salida" value="{{ $busqueda['fecha_salida'] }}">
                    <input type="hidden" name="personas" value="{{ $busqueda['personas'] }}">

                    <table>
                        <thead>
                        <tr><th></th><th>Habitación</th><th>Torre</th><th>Piso</th><th>Tipo</th><th>Capacidad</th></tr>
                        </thead>
                        <tbody>
                        @foreach ($disponibles as $h)
                            <tr>
                                <td>
                                    <input type="radio" name="id_habitacion" value="{{ $h['id_habitacion'] }}"
                                           style="width:auto"
                                           @checked((int) old('id_habitacion') === (int) $h['id_habitacion'])>
                                </td>
                                <td>{{ $h['numero_habitacion'] }}</td>
                                <td>{{ $h['torre'] }}</td>
                                <td>{{ $h['piso'] }}</td>
                                <td>{{ $h['tipo_habitacion'] }}</td>
                                <td>{{ $h['capacidad_min'] }} a {{ $h['capacidad_max'] }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <label for="tipo_documento">Documento del huésped</label>
                    <select id="tipo_documento" name="tipo_documento" class="corto">
                        <option value="">Tipo</option>
                        @foreach ($tiposDocumento as $codigo => $nombre)
                            <option value="{{ $codigo }}" @selected(old('tipo_documento') === $codigo)>{{ $codigo }} - {{ $nombre }}</option>
                        @endforeach
                    </select>
                    <input name="numero_documento" maxlength="30" class="corto" placeholder="Número"
                           value="{{ old('numero_documento') }}">
                    <p><small>El huésped debe estar registrado en Huéspedes.</small></p>

                    <p>
                        <button class="btn" type="submit">Crear reserva</button>
                        <a class="btn gris" href="{{ route('reservas.index') }}">Cancelar</a>
                    </p>
                </form>
            @endif
        </div>
    @endif
@endsection
