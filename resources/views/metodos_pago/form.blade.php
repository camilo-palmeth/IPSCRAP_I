@extends('layouts.app')
@section('titulo', $metodo ? 'Editar método de pago' : 'Nuevo método de pago')

@section('contenido')
    <h1>{{ $metodo ? 'Editar método de pago' : 'Nuevo método de pago' }}</h1>
    <div class="card">
        <form method="POST"
              action="{{ $metodo ? route('metodos_pago.update', $metodo['id_metodo_pago']) : route('metodos_pago.store') }}">
            @csrf
            @if ($metodo) @method('PUT') @endif

            <label for="nombre_metodo">Nombre del método</label>
            <input id="nombre_metodo" name="nombre_metodo" maxlength="50"
                   value="{{ old('nombre_metodo', $metodo['nombre_metodo'] ?? '') }}">

            <p>
                <button class="btn" type="submit">Guardar</button>
                <a class="btn gris" href="{{ route('metodos_pago.index') }}">Cancelar</a>
            </p>
        </form>
    </div>
@endsection
