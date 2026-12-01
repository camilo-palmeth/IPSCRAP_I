@extends('layouts.app')
@section('titulo', 'Estados de habitación')

@section('contenido')
    <h1>Estados de habitación</h1>
    <p>Catálogo fijo definido en la base de datos (solo consulta).</p>
    <table>
        <thead><tr><th>ID</th><th>Estado</th><th>Descripción</th></tr></thead>
        <tbody>
        @foreach ($estados as $estado)
            <tr>
                <td>{{ $estado['id_estado_habitacion'] }}</td>
                <td>{{ $estado['estado_habitacion'] }}</td>
                <td>{{ $estado['descripcion'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
