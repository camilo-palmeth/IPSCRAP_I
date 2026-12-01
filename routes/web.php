<?php
use App\Http\Controllers\ConceptoPagoController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\MetodoPagoController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\ConsumoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EstadoHabitacionController;
use App\Http\Controllers\HabitacionController;
use App\Http\Controllers\HuespedController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\TarifaController;
use App\Http\Controllers\TarifaServicioController;
use App\Http\Controllers\TemporadaController;
use App\Http\Controllers\TipoHabitacionController;
use App\Http\Controllers\TrabajadorController;
use App\Http\Middleware\RequierePermiso;
use Illuminate\Support\Facades\Route;

// Acceso: solo entran trabajadores con sesión iniciada.
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
});

Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
Route::get('/', fn () => view('inicio'))->name('inicio');

    // Habitaciones. Consultar: cualquier trabajador. Cambiar estado: HABITACION_ESTADO_CAMBIAR.
    // Crear, editar y eliminar: CATALOGOS_GESTIONAR. Las rutas fijas van antes que las que llevan {id}.
    Route::prefix('habitaciones')->name('habitaciones.')->group(function () {
        Route::get('/', [HabitacionController::class, 'index'])->name('index');
        Route::get('disponibles', [HabitacionController::class, 'disponibles'])->name('disponibles');

        Route::patch('{id}/estado', [HabitacionController::class, 'cambiarEstado'])
            ->whereNumber('id')
            ->middleware(RequierePermiso::class . ':HABITACION_ESTADO_CAMBIAR')
            ->name('estado');

        Route::middleware(RequierePermiso::class . ':CATALOGOS_GESTIONAR')->group(function () {
            Route::get('crear', [HabitacionController::class, 'create'])->name('create');
            Route::post('/', [HabitacionController::class, 'store'])->name('store');
            Route::get('{id}/editar', [HabitacionController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('{id}', [HabitacionController::class, 'update'])->whereNumber('id')->name('update');
            Route::delete('{id}', [HabitacionController::class, 'destroy'])->whereNumber('id')->name('destroy');
        });
    });

    // Catálogos: CATALOGOS_GESTIONAR.
    Route::middleware(RequierePermiso::class . ':CATALOGOS_GESTIONAR')->group(function () {
        Route::prefix('tipos-habitacion')->name('tipos.')->group(function () {
            Route::get('/', [TipoHabitacionController::class, 'index'])->name('index');
            Route::get('crear', [TipoHabitacionController::class, 'create'])->name('create');
            Route::post('/', [TipoHabitacionController::class, 'store'])->name('store');
            Route::get('{id}/editar', [TipoHabitacionController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('{id}', [TipoHabitacionController::class, 'update'])->whereNumber('id')->name('update');
            Route::delete('{id}', [TipoHabitacionController::class, 'destroy'])->whereNumber('id')->name('destroy');
        });

        Route::get('estados-habitacion', [EstadoHabitacionController::class, 'index'])->name('estados.index');

        Route::prefix('servicios')->name('servicios.')->group(function () {
            Route::get('/', [ServicioController::class, 'index'])->name('index');
            Route::get('crear', [ServicioController::class, 'create'])->name('create');
            Route::post('/', [ServicioController::class, 'store'])->name('store');
            Route::get('{id}/editar', [ServicioController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('{id}', [ServicioController::class, 'update'])->whereNumber('id')->name('update');
            Route::delete('{id}', [ServicioController::class, 'destroy'])->whereNumber('id')->name('destroy');
        });
    });

    // Temporadas, tarifas de habitaciones y tarifas de servicios: TARIFAS_GESTIONAR.
    Route::middleware(RequierePermiso::class . ':TARIFAS_GESTIONAR')->group(function () {
        Route::prefix('temporadas')->name('temporadas.')->group(function () {
            Route::get('/', [TemporadaController::class, 'index'])->name('index');
            Route::get('crear', [TemporadaController::class, 'create'])->name('create');
            Route::post('/', [TemporadaController::class, 'store'])->name('store');
            Route::get('{id}/editar', [TemporadaController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('{id}', [TemporadaController::class, 'update'])->whereNumber('id')->name('update');
            Route::delete('{id}', [TemporadaController::class, 'destroy'])->whereNumber('id')->name('destroy');
        });

        Route::prefix('tarifas')->name('tarifas.')->group(function () {
            Route::get('/', [TarifaController::class, 'index'])->name('index');
            Route::get('crear', [TarifaController::class, 'create'])->name('create');
            Route::post('/', [TarifaController::class, 'store'])->name('store');
            Route::get('{id}/editar', [TarifaController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('{id}', [TarifaController::class, 'update'])->whereNumber('id')->name('update');
            Route::delete('{id}', [TarifaController::class, 'destroy'])->whereNumber('id')->name('destroy');
        });

        Route::prefix('tarifas-servicio')->name('tarifas_servicio.')->group(function () {
            Route::get('/', [TarifaServicioController::class, 'index'])->name('index');
            Route::get('crear', [TarifaServicioController::class, 'create'])->name('create');
            Route::post('/', [TarifaServicioController::class, 'store'])->name('store');
            Route::get('{id}/editar', [TarifaServicioController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('{id}', [TarifaServicioController::class, 'update'])->whereNumber('id')->name('update');
            Route::delete('{id}', [TarifaServicioController::class, 'destroy'])->whereNumber('id')->name('destroy');
        });
                Route::prefix('metodos-pago')->name('metodos_pago.')->group(function () {
            Route::get('/', [MetodoPagoController::class, 'index'])->name('index');
            Route::get('crear', [MetodoPagoController::class, 'create'])->name('create');
            Route::post('/', [MetodoPagoController::class, 'store'])->name('store');
            Route::get('{id}/editar', [MetodoPagoController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('{id}', [MetodoPagoController::class, 'update'])->whereNumber('id')->name('update');
            Route::delete('{id}', [MetodoPagoController::class, 'destroy'])->whereNumber('id')->name('destroy');
        });

        Route::prefix('conceptos-pago')->name('conceptos_pago.')->group(function () {
            Route::get('/', [ConceptoPagoController::class, 'index'])->name('index');
            Route::get('crear', [ConceptoPagoController::class, 'create'])->name('create');
            Route::post('/', [ConceptoPagoController::class, 'store'])->name('store');
            Route::get('{id}/editar', [ConceptoPagoController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('{id}', [ConceptoPagoController::class, 'update'])->whereNumber('id')->name('update');
            Route::delete('{id}', [ConceptoPagoController::class, 'destroy'])->whereNumber('id')->name('destroy');
        });
    });

    // Roles y permisos: ROL_GESTIONAR.
    Route::prefix('roles')->name('roles.')
        ->middleware(RequierePermiso::class . ':ROL_GESTIONAR')
        ->group(function () {
            Route::get('/', [RolController::class, 'index'])->name('index');
            Route::get('crear', [RolController::class, 'create'])->name('create');
            Route::post('/', [RolController::class, 'store'])->name('store');
            Route::get('{id}/editar', [RolController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('{id}', [RolController::class, 'update'])->whereNumber('id')->name('update');
        });

    // Trabajadores: TRABAJADOR_GESTIONAR.
    Route::prefix('trabajadores')->name('trabajadores.')
        ->middleware(RequierePermiso::class . ':TRABAJADOR_GESTIONAR')
        ->group(function () {
            Route::get('/', [TrabajadorController::class, 'index'])->name('index');
            Route::get('crear', [TrabajadorController::class, 'create'])->name('create');
            Route::post('/', [TrabajadorController::class, 'store'])->name('store');
            Route::get('{id}/editar', [TrabajadorController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('{id}', [TrabajadorController::class, 'update'])->whereNumber('id')->name('update');
        });

    // Huéspedes. Consultar: HUESPED_CONSULTAR o HUESPED_GESTIONAR. Crear, editar y cuentas: HUESPED_GESTIONAR.
    Route::prefix('huespedes')->name('huespedes.')->group(function () {
        Route::get('/', [HuespedController::class, 'index'])
            ->middleware(RequierePermiso::class . ':HUESPED_CONSULTAR,HUESPED_GESTIONAR')
            ->name('index');

        Route::middleware(RequierePermiso::class . ':HUESPED_GESTIONAR')->group(function () {
            Route::get('crear', [HuespedController::class, 'create'])->name('create');
            Route::post('/', [HuespedController::class, 'store'])->name('store');
            Route::get('{id}/editar', [HuespedController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('{id}', [HuespedController::class, 'update'])->whereNumber('id')->name('update');
            Route::get('{id}/cuenta', [HuespedController::class, 'cuenta'])->whereNumber('id')->name('cuenta');
            Route::put('{id}/cuenta', [HuespedController::class, 'guardarCuenta'])->whereNumber('id')->name('cuenta.guardar');
        });
    });

    // Reservas. Ver: cualquiera de los tres permisos. Crear y cambiar habitaciones: RESERVA_PRESENCIAL_CREAR.
    // Cambiar estado: RESERVA_ESTADO_CAMBIAR. 'crear' va antes que las rutas con {id}.
    Route::prefix('reservas')->name('reservas.')->group(function () {
        $ver = RequierePermiso::class . ':RESERVA_PRESENCIAL_CREAR,RESERVA_ESTADO_CAMBIAR,CUENTA_CONSULTAR';
        $crear = RequierePermiso::class . ':RESERVA_PRESENCIAL_CREAR';
        $estado = RequierePermiso::class . ':RESERVA_ESTADO_CAMBIAR';

        Route::get('/', [ReservaController::class, 'index'])->middleware($ver)->name('index');
        Route::get('crear', [ReservaController::class, 'create'])->middleware($crear)->name('create');
        Route::post('/', [ReservaController::class, 'store'])->middleware($crear)->name('store');
        Route::get('{id}', [ReservaController::class, 'show'])->whereNumber('id')->middleware($ver)->name('show');
        Route::patch('{id}/estado', [ReservaController::class, 'cambiarEstado'])
            ->whereNumber('id')->middleware($estado)->name('estado');
        Route::post('{id}/habitaciones', [ReservaController::class, 'agregarHabitacion'])
            ->whereNumber('id')->middleware($crear)->name('habitaciones.agregar');
        Route::delete('{id}/habitaciones/{detalle}', [ReservaController::class, 'quitarHabitacion'])
            ->whereNumber('id')->whereNumber('detalle')->middleware($crear)->name('habitaciones.quitar');
    });
        // Servicios consumidos por reserva. Ver: SERVICIO_CONSUMO_CREAR o CUENTA_CONSULTAR. Cargar y eliminar: SERVICIO_CONSUMO_CREAR.
    Route::get('reservas/{id}/consumos', [ConsumoController::class, 'index'])
        ->whereNumber('id')
        ->middleware(RequierePermiso::class . ':SERVICIO_CONSUMO_CREAR,CUENTA_CONSULTAR')
        ->name('consumos.index');

    Route::post('reservas/{id}/consumos', [ConsumoController::class, 'store'])
        ->whereNumber('id')
        ->middleware(RequierePermiso::class . ':SERVICIO_CONSUMO_CREAR')
        ->name('consumos.store');

    Route::delete('reservas/{id}/consumos/{consumo}', [ConsumoController::class, 'destroy'])
        ->whereNumber('id')->whereNumber('consumo')
        ->middleware(RequierePermiso::class . ':SERVICIO_CONSUMO_CREAR')
        ->name('consumos.destroy');
            // Pagos y devoluciones por reserva. Ver: PAGO_REGISTRAR, DEVOLUCION_REGISTRAR o CUENTA_CONSULTAR.
    // Registrar pagos: PAGO_REGISTRAR. Registrar devoluciones: DEVOLUCION_REGISTRAR.
    Route::get('reservas/{id}/pagos', [PagoController::class, 'index'])
        ->whereNumber('id')
        ->middleware(RequierePermiso::class . ':PAGO_REGISTRAR,DEVOLUCION_REGISTRAR,CUENTA_CONSULTAR')
        ->name('pagos.index');

    Route::post('reservas/{id}/pagos', [PagoController::class, 'store'])
        ->whereNumber('id')
        ->middleware(RequierePermiso::class . ':PAGO_REGISTRAR')
        ->name('pagos.store');

    Route::post('reservas/{id}/devoluciones', [DevolucionController::class, 'store'])
        ->whereNumber('id')
        ->middleware(RequierePermiso::class . ':DEVOLUCION_REGISTRAR')
        ->name('devoluciones.store');
    
            // Facturas. Ver: FACTURA_CONSULTAR o FACTURA_GENERAR. Generar y registrar entrega: FACTURA_GENERAR. Anular: FACTURA_ANULAR.
    Route::get('facturas', [FacturaController::class, 'index'])
        ->middleware(RequierePermiso::class . ':FACTURA_CONSULTAR,FACTURA_GENERAR')
        ->name('facturas.index');

    Route::get('facturas/{id}', [FacturaController::class, 'show'])
        ->whereNumber('id')
        ->middleware(RequierePermiso::class . ':FACTURA_CONSULTAR,FACTURA_GENERAR')
        ->name('facturas.show');

    Route::get('reservas/{id}/facturar', [FacturaController::class, 'create'])
        ->whereNumber('id')
        ->middleware(RequierePermiso::class . ':FACTURA_GENERAR')
        ->name('facturas.create');

    Route::post('reservas/{id}/facturar', [FacturaController::class, 'store'])
        ->whereNumber('id')
        ->middleware(RequierePermiso::class . ':FACTURA_GENERAR')
        ->name('facturas.store');

    Route::patch('facturas/{id}/entrega', [FacturaController::class, 'entrega'])
        ->whereNumber('id')
        ->middleware(RequierePermiso::class . ':FACTURA_GENERAR')
        ->name('facturas.entrega');

    Route::patch('facturas/{id}/anular', [FacturaController::class, 'anular'])
        ->whereNumber('id')
        ->middleware(RequierePermiso::class . ':FACTURA_ANULAR')
        ->name('facturas.anular');
});
