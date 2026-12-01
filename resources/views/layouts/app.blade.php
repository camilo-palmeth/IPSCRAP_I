<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Hotel San José')</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; margin: 0; background: #f4f6f8; color: #222; }
        nav { background: #1f3a5f; padding: 12px 24px; }
        nav a { color: #fff; margin-right: 20px; text-decoration: none; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        main { max-width: 1000px; margin: 24px auto; padding: 0 16px; }
        h1 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 8px 10px; border-bottom: 1px solid #ddd; text-align: left; font-size: 14px; }
        th { background: #e8edf3; }
        .card { background: #fff; padding: 16px; border-radius: 6px; margin-bottom: 16px; }
        label { display: block; margin-top: 10px; font-weight: bold; font-size: 14px; }
        input, select { padding: 6px; width: 100%; max-width: 360px; box-sizing: border-box; }
        input.corto, select.corto { width: auto; }
        .btn { display: inline-block; background: #1f3a5f; color: #fff; border: 0; padding: 7px 14px;
               border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 14px; }
        .btn.rojo { background: #b3261e; }
        .btn.gris { background: #6b7280; }
        .ok { background: #d9f2e0; border-left: 4px solid #2e7d32; padding: 10px; margin-bottom: 16px; }
        .error { background: #fde2e0; border-left: 4px solid #b3261e; padding: 10px; margin-bottom: 16px; }
        .error ul { margin: 6px 0 0 18px; padding: 0; }
        form.en-linea { display: inline; }
        .acciones { white-space: nowrap; }
    </style>
    .acciones { white-space: nowrap; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/hotel.css') }}">
</head>
</head>
<body>
@auth
<nav>
    <a href="{{ route('habitaciones.index') }}">Habitaciones</a>
    <a href="{{ route('habitaciones.disponibles') }}">Disponibilidad</a>

    @if (auth()->user()->tienePermiso('RESERVA_PRESENCIAL_CREAR') || auth()->user()->tienePermiso('RESERVA_ESTADO_CAMBIAR') || auth()->user()->tienePermiso('CUENTA_CONSULTAR'))
        <a href="{{ route('reservas.index') }}">Reservas</a>
    @endif
    
    @if (auth()->user()->tienePermiso('FACTURA_CONSULTAR') || auth()->user()->tienePermiso('FACTURA_GENERAR'))
    <a href="{{ route('facturas.index') }}">Facturas</a>
@endif

    @if (auth()->user()->tienePermiso('HUESPED_CONSULTAR') || auth()->user()->tienePermiso('HUESPED_GESTIONAR'))
        <a href="{{ route('huespedes.index') }}">Huéspedes</a>
    @endif

    @if (auth()->user()->tienePermiso('CATALOGOS_GESTIONAR'))
        <a href="{{ route('tipos.index') }}">Tipos de habitación</a>
        <a href="{{ route('estados.index') }}">Estados</a>
        <a href="{{ route('servicios.index') }}">Servicios</a>
    @endif

    @if (auth()->user()->tienePermiso('TARIFAS_GESTIONAR'))
        <a href="{{ route('tarifas.index') }}">Tarifas</a>
        <a href="{{ route('temporadas.index') }}">Temporadas</a>
        <a href="{{ route('tarifas_servicio.index') }}">Tarifas de servicios</a>
    @endif

    @if (auth()->user()->tienePermiso('ROL_GESTIONAR'))
        <a href="{{ route('roles.index') }}">Roles</a>
    @endif

    @if (auth()->user()->tienePermiso('TRABAJADOR_GESTIONAR'))
        <a href="{{ route('trabajadores.index') }}">Trabajadores</a>
    @endif

    <span style="float: right; color: #fff;">
        {{ auth()->user()->nombres }}
        <form class="en-linea" method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn gris" type="submit">Cerrar sesión</button>
        </form>
    </span>
</nav>
@endauth
<main>
    @if (session('ok'))
        <div class="ok">{{ session('ok') }}</div>
    @endif

    @if (session('error') || $errors->any())
        <div class="error">
            @if (session('error'))
                <strong>{{ session('error') }}</strong>
            @endif
            @if ($errors->any())
                <ul>
                    @foreach ($errors->all() as $mensaje)
                        <li>{{ $mensaje }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    @yield('contenido')
</main>
</body>
</html>
