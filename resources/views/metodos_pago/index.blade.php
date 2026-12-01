@extends('layouts.app')
@section('titulo', 'Métodos de pago')

@section('contenido')
    <h1>Métodos de pago</h1>
    <p><a class="btn" href="{{ route('metodos_pago.create') }}">+ Nuevo método</a></p>
    <table>
        <thead>
        <tr><th>ID</th><th>Método</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @forelse ($metodos as $metodo)
            <tr>
                <td>{{ $metodo['id_metodo_pago'] }}</td>
                <td>{{ $metodo['nombre_metodo'] }}</td>
                <td class="acciones">
                    <a class="btn gris" href="{{ route('metodos_pago.edit', $metodo['id_metodo_pago']) }}">Editar</a>
                    <form class="en-linea" method="POST"
                          action="{{ route('metodos_pago.destroy', $metodo['id_metodo_pago']) }}"
                          onsubmit="return confirm('¿Eliminar este método de pago?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn rojo" type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3">No hay métodos de pago registrados.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
