@extends('layouts.app')
@section('titulo', 'Tarifas')

@section('contenido')
    <h1>Tarifas de habitaciones</h1>
    <p><a class="btn" href="{{ route('tarifas.create') }}">+ Nueva tarifa</a></p>

    <form method="GET" action="{{ route('tarifas.index') }}" class="card">
        <label for="temporada">Filtrar por temporada</label>
        <select id="temporada" name="temporada" class="corto" onchange="this.form.submit()">
            <option value="">Todas</option>
            @foreach ($temporadas as $temporada)
                <option value="{{ $temporada['id_temporada'] }}"
                        @selected($temporadaSeleccionada === $temporada['id_temporada'])>
                    {{ $temporada['nombre_temporada'] }}
                </option>
            @endforeach
        </select>
    </form>

    <table>
        <thead>
        <tr><th>Temporada</th><th>Tipo de habitación</th><th>Personas</th><th>Precio por noche</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @forelse ($tarifas as $tarifa)
            <tr>
                <td>{{ $tarifa['nombre_temporada'] }}</td>
                <td>{{ $tarifa['tipo_habitacion'] }}</td>
                <td>{{ $tarifa['cantidad_personas'] }}</td>
                <td>$ {{ number_format((float) $tarifa['precio_noche'], fmod((float) $tarifa['precio_noche'], 1) == 0.0 ? 0 : 2, ',', '.') }}</td>
                <td class="acciones">
                    <a class="btn gris" href="{{ route('tarifas.edit', $tarifa['id_tarifa']) }}">Editar</a>
                    <form class="en-linea" method="POST"
                          action="{{ route('tarifas.destroy', $tarifa['id_tarifa']) }}"
                          onsubmit="return confirm('¿Eliminar esta tarifa?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn rojo" type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No hay tarifas registradas.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
