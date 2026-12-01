@extends('layouts.app')
@section('titulo', 'Tarifas de servicios')

@section('contenido')
    <h1>Tarifas de servicios</h1>
    <p><a class="btn" href="{{ route('tarifas_servicio.create') }}">+ Nueva tarifa de servicio</a></p>

    <form method="GET" action="{{ route('tarifas_servicio.index') }}" class="card">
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
        <tr><th>Temporada</th><th>Servicio</th><th>Precio</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @forelse ($tarifas as $tarifa)
            <tr>
                <td>{{ $tarifa['nombre_temporada'] }}</td>
                <td>{{ $tarifa['nombre_servicio'] }}</td>
                <td>$ {{ number_format((float) $tarifa['precio_servicio'], fmod((float) $tarifa['precio_servicio'], 1) == 0.0 ? 0 : 2, ',', '.') }}</td>
                <td class="acciones">
                    <a class="btn gris" href="{{ route('tarifas_servicio.edit', $tarifa['id_tarifa_servicio']) }}">Editar</a>
                    <form class="en-linea" method="POST"
                          action="{{ route('tarifas_servicio.destroy', $tarifa['id_tarifa_servicio']) }}"
                          onsubmit="return confirm('¿Eliminar esta tarifa de servicio?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn rojo" type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">No hay tarifas de servicios registradas.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
