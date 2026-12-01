@extends('layouts.app')
@section('titulo', $concepto ? 'Editar concepto de pago' : 'Nuevo concepto de pago')

@section('contenido')
    <h1>{{ $concepto ? 'Editar concepto de pago' : 'Nuevo concepto de pago' }}</h1>
    <div class="card">
        <form method="POST"
              action="{{ $concepto ? route('conceptos_pago.update', $concepto['id_concepto_pago']) : route('conceptos_pago.store') }}">
            @csrf
            @if ($concepto) @method('PUT') @endif

            <label for="nombre_concepto">Nombre del concepto</label>
            <input id="nombre_concepto" name="nombre_concepto" maxlength="50"
                   value="{{ old('nombre_concepto', $concepto['nombre_concepto'] ?? '') }}">

            <label for="descripcion">Descripción (opcional)</label>
            <input id="descripcion" name="descripcion" maxlength="255"
                   value="{{ old('descripcion', $concepto['descripcion'] ?? '') }}">

            <p>
                <button class="btn" type="submit">Guardar</button>
                <a class="btn gris" href="{{ route('conceptos_pago.index') }}">Cancelar</a>
            </p>
        </form>
    </div>
@endsection
