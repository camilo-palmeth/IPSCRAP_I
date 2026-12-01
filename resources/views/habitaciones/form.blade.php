@extends('layouts.app')
@section('titulo', $habitacion ? 'Editar habitación' : 'Nueva habitación')

@section('contenido')
    <h1>{{ $habitacion ? 'Editar habitación' : 'Nueva habitación' }}</h1>
    <div class="card">
        <form method="POST"
              action="{{ $habitacion ? route('habitaciones.update', $habitacion['id_habitacion']) : route('habitaciones.store') }}">
            @csrf
            @if ($habitacion) @method('PUT') @endif

            <label for="id_tipo_habitacion">Tipo de habitación</label>
            <select id="id_tipo_habitacion" name="id_tipo_habitacion">
                <option value="">-- Seleccione --</option>
                @foreach ($tipos as $t)
                    <option value="{{ $t['id_tipo_habitacion'] }}"
                        @selected((string) old('id_tipo_habitacion', $habitacion['id_tipo_habitacion'] ?? '') === (string) $t['id_tipo_habitacion'])>
                        {{ $t['tipo_habitacion'] }} ({{ $t['capacidad_min'] }} a {{ $t['capacidad_max'] }} personas)
                    </option>
                @endforeach
            </select>

            @unless ($habitacion)
                <label for="id_estado_habitacion">Estado inicial</label>
                <select id="id_estado_habitacion" name="id_estado_habitacion">
                    <option value="">-- Seleccione --</option>
                    @foreach ($estados as $e)
                        <option value="{{ $e['id_estado_habitacion'] }}"
                            @selected((string) old('id_estado_habitacion') === (string) $e['id_estado_habitacion'])>
                            {{ $e['estado_habitacion'] }}
                        </option>
                    @endforeach
                </select>
            @endunless

            <label for="torre">Torre</label>
            <input id="torre" name="torre" type="number" min="1" max="255" class="corto"
                   value="{{ old('torre', $habitacion['torre'] ?? '') }}">

            <label for="piso">Piso</label>
            <input id="piso" name="piso" type="number" min="1" max="255" class="corto"
                   value="{{ old('piso', $habitacion['piso'] ?? '') }}">

            <label for="numero_habitacion">Número de habitación</label>
            <input id="numero_habitacion" name="numero_habitacion" type="number" min="1" class="corto"
                   value="{{ old('numero_habitacion', $habitacion['numero_habitacion'] ?? '') }}">

            <p style="font-size:13px;color:#555;">
                La base de datos solo acepta: Torre 1 → piso 2: 201-209, piso 3: 301-307;
                Torre 2 → piso 2: 210-221, piso 3: 310-321.
            </p>

            @if ($habitacion)
                <p style="font-size:13px;color:#555;">El estado se cambia desde el listado de habitaciones.</p>
            @endif

            <p>
                <button class="btn" type="submit">Guardar</button>
                <a class="btn gris" href="{{ route('habitaciones.index') }}">Cancelar</a>
            </p>
        </form>
    </div>
@endsection
