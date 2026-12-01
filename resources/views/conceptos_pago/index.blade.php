@extends('layouts.app')
@section('titulo', 'Conceptos de pago')

@section('contenido')
    <h1>Conceptos de pago</h1>
    <p><a class="btn" href="{{ route('conceptos_pago.create') }}">+ Nuevo concepto</a></p>
    <table>
        <thead>
        <tr><th>ID</th><th>Concepto</th><th>Descripción</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        @forelse ($conceptos as $concepto)
            <tr>
                <td>{{ $concepto['id_concepto_pago'] }}</td>
                <td>{{ $concepto['nombre_concepto'] }}</td>
                <td>{{ $concepto['descripcion'] }}</td>
                <td class="acciones">
                    <a class="btn gris" href="{{ route('conceptos_pago.edit', $concepto['id_concepto_pago']) }}">Editar</a>
                    <form class="en-linea" method="POST"
                          action="{{ route('conceptos_pago.destroy', $concepto['id_concepto_pago']) }}"
                          onsubmit="return confirm('¿Eliminar este concepto de pago?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn rojo" type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">No hay conceptos de pago registrados.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
