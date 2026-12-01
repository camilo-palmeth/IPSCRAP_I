@extends('layouts.app')
@section('titulo', 'Inicio')

@section('contenido')
    @php
        $usuario = auth()->user();
        $puede = fn (string ...$codigos) => collect($codigos)->contains(fn ($c) => $usuario->tienePermiso($c));

        // [icono, nombre, descripción, ruta, ¿se muestra?]
        $secciones = [
            'Operación diaria' => [
                ['🛏️', 'Habitaciones', 'Estado y consulta', 'habitaciones.index', true],
                ['📅', 'Reservas', 'Consultar y gestionar', 'reservas.index',
                    $puede('RESERVA_PRESENCIAL_CREAR', 'RESERVA_ESTADO_CAMBIAR', 'CUENTA_CONSULTAR')],
                ['➕', 'Nueva reserva', 'Registro presencial', 'reservas.create', $puede('RESERVA_PRESENCIAL_CREAR')],
                ['👥', 'Huéspedes', 'Datos de los clientes', 'huespedes.index', $puede('HUESPED_CONSULTAR', 'HUESPED_GESTIONAR')],
            ],
            'Facturación' => [
                ['🧾', 'Facturas', 'Emitidas y anuladas', 'facturas.index', $puede('FACTURA_CONSULTAR', 'FACTURA_GENERAR')],
            ],
            'Catálogos' => [
                ['🏨', 'Tipos de habitación', 'Categorías y capacidad', 'tipos.index', $puede('CATALOGOS_GESTIONAR')],
                ['🛎️', 'Servicios', 'Servicios del hotel', 'servicios.index', $puede('CATALOGOS_GESTIONAR')],
                ['🚦', 'Estados de habitación', 'Consulta', 'estados.index', $puede('CATALOGOS_GESTIONAR')],
                ['💳', 'Métodos de pago', 'Formas de pago', 'metodos_pago.index', $puede('CATALOGOS_GESTIONAR')],
                ['🏷️', 'Conceptos de pago', 'Abonos, saldos y más', 'conceptos_pago.index', $puede('CATALOGOS_GESTIONAR')],
            ],
            'Tarifas' => [
                ['🌤️', 'Temporadas', 'Alta, media y baja', 'temporadas.index', $puede('TARIFAS_GESTIONAR')],
                ['💲', 'Tarifas de habitación', 'Precio por noche', 'tarifas.index', $puede('TARIFAS_GESTIONAR')],
                ['🍽️', 'Tarifas de servicio', 'Precio por servicio', 'tarifas_servicio.index', $puede('TARIFAS_GESTIONAR')],
            ],
            'Administración' => [
                ['🔐', 'Roles y permisos', 'Accesos por rol', 'roles.index', $puede('ROL_GESTIONAR')],
                ['🧑‍💼', 'Trabajadores', 'Personal del hotel', 'trabajadores.index', $puede('TRABAJADOR_GESTIONAR')],
            ],
        ];
    @endphp

    <div class="contenedor">
<div class="hero" style="background-image: linear-gradient(135deg, rgba(8,22,51,.85), rgba(8,22,51,.35)), url('{{ asset('img/portada.jpg') }}');">            <span class="logo">SJ</span>
            <h1>IPSCRAP</h1>
            <p>Hotel San José · Sistema de Gestión</p>
        </div>

        @foreach ($secciones as $titulo => $mosaicos)
            @php $visibles = array_filter($mosaicos, fn ($m) => $m[4]); @endphp
            @if (count($visibles) > 0)
                <h2 class="seccion-titulo">{{ $titulo }}</h2>
                <div class="rejilla">
                    @foreach ($visibles as [$icono, $nombre, $detalle, $ruta])
                        <a class="mosaico" href="{{ route($ruta) }}">
                            <span class="icono">{{ $icono }}</span>
                            <span><strong>{{ $nombre }}</strong><small>{{ $detalle }}</small></span>
                        </a>
                    @endforeach
                </div>
            @endif
        @endforeach
    </div>
@endsection
