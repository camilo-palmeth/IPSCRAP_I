@extends('layouts.app')
@section('titulo', 'Iniciar sesión')

@section('contenido')
    <h1>Iniciar sesión</h1>
    <div class="card" style="max-width: 420px;">
        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <label for="nombre_usuario">Usuario</label>
            <input id="nombre_usuario" name="nombre_usuario" maxlength="50" autocomplete="username" autofocus
                   value="{{ old('nombre_usuario') }}">

            <label for="password">Contraseña</label>
            <input id="password" name="password" type="password" maxlength="72" autocomplete="current-password">

            <p><button class="btn" type="submit">Entrar</button></p>
        </form>
    </div>
@endsection