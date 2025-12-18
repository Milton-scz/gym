<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\TipoUsuarioController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\VisitaController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EntrenadorController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\MenuDinamicoController;
use App\Http\Controllers\EncargadoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\MembresiaController;
use App\Http\Controllers\PromocionController;
use App\Http\Controllers\PrecioServicioController;
use App\Http\Controllers\EvaluacionFisicaController;
use App\Http\Controllers\AntecedenteMedicoController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\PropietarioController;
use App\Http\Middleware\VisitaPaginaMiddleware;
use App\Http\Middleware\VerificarEncargado;
use App\Http\Middleware\VerificarCliente;
use App\Http\Middleware\VerificarPropietario;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PagoFacilController;
use App\Http\Controllers\SearchController;

Route::get('/', function () {
    return view('home');
});
Route::get('/login', function () {
    return Inertia::render('Auth/Login');
})->name('sesion.login');
Route::get('/register', function () {
    return Inertia::render('Auth/Register');
})->name('sesion.register');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [LoginController::class, 'create'])
        ->name('password.request');
    Route::post('/forgot-password', [LoginController::class, 'store'])
        ->name('password.email');
    Route::get('/reset-password/{token}', [LoginController::class, 'create'])
        ->name('password.reset');
    Route::post('/reset-password', [LoginController::class, 'store'])
        ->name('password.update');
});

Route::post('/pagos/generar-cobro', [PagoFacilController::class, 'generarCobro'])->name('consumirServicio2');
Route::get('/pagos/consultar', [PagoFacilController::class, 'consultar'])->name('pagos.consultar');
Route::post('/pagofacil/callback', [PagoFacilController::class, 'callback'])->name('pagofacil.callback');
Route::post('/notificacionesPagoFacil', [PagoFacilController::class, 'notificacionPagoFacil']);

Route::get('/api/visitas', [VisitaController::class, 'obtenerVisitas'])->name('api.visitas');
Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::get('/menu-options', [MenuController::class, 'getMenuOptions'])->name('menu.options');

Route::middleware([VisitaPaginaMiddleware::class])->group(function () {
    Route::middleware(['auth'])->group(function () {
        Route::prefix('perfil')->group(function () {
            Route::get('edit', [PerfilController::class, 'edit'])->name('perfil.edit');
            Route::put('update', [PerfilController::class, 'update'])->name('perfil.update');
        });
    });
});

Route::middleware([VisitaPaginaMiddleware::class, VerificarPropietario::class])->group(function () {
    Route::middleware(['auth'])->group(function () {

        Route::get('/propietario', [DashboardController::class, 'propietario'])
        ->name('propietario');

        Route::prefix('propietario')->group(function () {
            Route::get('index', [PropietarioController::class, 'index'])->name('propietario.index');
            Route::get('create', [PropietarioController::class, 'create'])->name('propietario.create');
            Route::post('store', [PropietarioController::class, 'store'])->name('propietario.store');
            Route::get('edit/{codigo}', [PropietarioController::class, 'edit'])->name('propietario.edit');
            Route::put('update/{codigo}', [PropietarioController::class, 'update'])->name('propietario.update');
            Route::delete('eliminar/{codigo}', [PropietarioController::class, 'destroy'])->name('propietario.destroy');
            Route::post('{codigo}/toggle-status', [PropietarioController::class, 'toggleStatus'])->name('propietario.toggle-status');
        });
        Route::prefix('tipoUsuario')->group(function () {
            Route::get('index', [TipoUsuarioController::class, 'index'])->name('tipoUsuario.index');
            Route::get('create', [TipoUsuarioController::class, 'create'])->name('tipoUsuario.create');
            Route::post('store', [TipoUsuarioController::class, 'store'])->name('tipoUsuario.store');
            Route::get('edit/{codTipoUsuario}', [TipoUsuarioController::class, 'edit'])->name('tipoUsuario.edit');
            Route::put('update/{codTipoUsuario}', [TipoUsuarioController::class, 'update'])->name('tipoUsuario.update');
            Route::delete('eliminar/{codTipoUsuario}', [TipoUsuarioController::class, 'destroy'])->name('tipoUsuario.destroy');
        });
        Route::prefix('entrenador')->group(function () {
            Route::get('index', [EntrenadorController::class, 'index'])->name('entrenadores.index');
            Route::get('create', [EntrenadorController::class, 'create'])->name('entrenadores.create');
            Route::post('store', [EntrenadorController::class, 'store'])->name('entrenadores.store');
            Route::get('edit/{codUsuario}', [EntrenadorController::class, 'edit'])->name('entrenadores.edit');
            Route::put('update/{codUsuario}', [EntrenadorController::class, 'update'])->name('entrenadores.update');
            Route::delete('eliminar/{codUsuario}', [EntrenadorController::class, 'destroy'])->name('entrenadores.destroy');
            Route::patch('/entrenadores/{id}/status', [EntrenadorController::class, 'updateStatus'])->name('entrenadores.update-status');
        });

        Route::prefix('encargado')->group(function () {
            Route::get('index', [EncargadoController::class, 'index'])->name('encargado.index');
            Route::get('create', [EncargadoController::class, 'create'])->name('encargado.create');
            Route::post('store', [EncargadoController::class, 'store'])->name('encargado.store');
            Route::get('edit/{codigo}', [EncargadoController::class, 'edit'])->name('encargado.edit');
            Route::put('update/{codigo}', [EncargadoController::class, 'update'])->name('encargado.update');
            Route::delete('eliminar/{codigo}', [EncargadoController::class, 'destroy'])->name('encargado.destroy');
            Route::patch('/entrenadores/{codigo}/status', [EncargadoController::class, 'updateStatus'])->name('encargado.update-status');
        });
        Route::get('/backups', [BackupController::class, 'index'])->name('backup.index');
        Route::post('/backups/create', [BackupController::class, 'createBackup'])->name('backup.create');
        Route::post('/backups/restore', [BackupController::class, 'restoreBackup'])->name('backup.restore');
        Route::get('/backups/download/{filename}', [BackupController::class, 'downloadBackup'])->name('backup.download');
        Route::post('/backups/delete', [BackupController::class, 'deleteBackup'])->name('backup.delete');

        Route::prefix('reportes')->group(function () {
            Route::get('/ventas', [ReporteController::class, 'ventas'])->name('reportes.ventas');
            Route::get('/membresias', [ReporteController::class, 'membresias'])->name('reportes.membresias');
            Route::get('/compras', [ReporteController::class, 'compras'])->name('reportes.compras');
        });
    });
});

Route::middleware([VisitaPaginaMiddleware::class, VerificarEncargado::class])->group(function () {
    Route::middleware(['auth'])->group(function () {

        Route::get('/encargado', [DashboardController::class, 'encargado'])->name('encargado');
        Route::prefix('categoria')->group(function () {
            Route::get('index', [CategoriaController::class, 'index'])->name('categoria.index');
            Route::get('create', [CategoriaController::class, 'create'])->name('categoria.create');
            Route::post('store', [CategoriaController::class, 'store'])->name('categoria.store');
            Route::get('edit/{codCategoria}', [CategoriaController::class, 'edit'])->name('categoria.edit');
            Route::put('update/{codCategoria}', [CategoriaController::class, 'update'])->name('categoria.update');
            Route::delete('eliminar/{codCategoria}', [CategoriaController::class, 'destroy'])->name('categoria.destroy');
        });
        Route::prefix('producto')->group(function () {
            Route::get('index', [ProductoController::class, 'index'])->name('producto.index');
            Route::get('create', [ProductoController::class, 'create'])->name('producto.create');
            Route::post('store', [ProductoController::class, 'store'])->name('producto.store');
            Route::get('edit/{codProducto}', [ProductoController::class, 'edit'])->name('producto.edit');
            Route::put('update/{codProducto}', [ProductoController::class, 'update'])->name('producto.update');
            Route::delete('eliminar/{codProducto}', [ProductoController::class, 'destroy'])->name('producto.destroy');
        });
        Route::prefix('cliente')->group(function () {
            Route::get('index', [ClienteController::class, 'index'])->name('cliente.index');
            Route::get('create', [ClienteController::class, 'create'])->name('cliente.create');
            Route::post('store', [ClienteController::class, 'store'])->name('cliente.store');
            Route::get('edit/{codUsuario}', [ClienteController::class, 'edit'])->name('cliente.edit');
            Route::put('update/{codUsuario}', [ClienteController::class, 'update'])->name('cliente.update');
            Route::delete('eliminar/{codUsuario}', [ClienteController::class, 'destroy'])->name('cliente.destroy');
            Route::post('estado/{codigo}/toggle-status', [ClienteController::class, 'toggleStatus'])->name('cliente.toggle-status');
        });
        Route::prefix('compra')->group(function () {
            Route::get('index', [CompraController::class, 'index'])->name('compras.index');
            Route::get('create', [CompraController::class, 'create'])->name('compras.create');
            Route::post('store', [CompraController::class, 'store'])->name('compras.store');
            Route::get('{codCompra}', [CompraController::class, 'show'])->name('compras.show');
            Route::get('edit/{codCompra}', [CompraController::class, 'edit'])->name('compras.edit');
            Route::put('update/{codCompra}', [CompraController::class, 'update'])->name('compras.update');
            Route::delete('eliminar/{codCompra}', [CompraController::class, 'destroy'])->name('compras.destroy');
        });
        Route::prefix('servicio')->group(function () {
            Route::get('index', [ServicioController::class, 'index'])->name('servicio.index');
            Route::get('create', [ServicioController::class, 'create'])->name('servicio.create');
            Route::post('store', [ServicioController::class, 'store'])->name('servicio.store');
            Route::get('{codServicio}', [ServicioController::class, 'show'])->name('servicio.show');
            Route::get('edit/{codServicio}', [ServicioController::class, 'edit'])->name('servicio.edit');
            Route::put('update/{codServicio}', [ServicioController::class, 'update'])->name('servicio.update');
            Route::delete('eliminar/{servicio}', [ServicioController::class, 'destroy'])->name('servicio.destroy');
            Route::patch('/servicios/{servicio}/estado', [ServicioController::class, 'updateEstado'])->name('servicio.updateEstado');
            Route::get('servicios/activos', [ServicioController::class, 'getActiveServices'])->name('servicio.activos');
            Route::get('servicios/estadisticas', [ServicioController::class, 'getStatistics'])->name('servicio.estadisticas');
        });
        Route::prefix('precio-servicio')->group(function () {
            Route::get('{codServicio}/index', [PrecioServicioController::class, 'index'])->name('precio-servicio.index');
            Route::get('{codServicio}/create', [PrecioServicioController::class, 'create'])->name('precio-servicio.create');
            Route::post('{codServicio}/store', [PrecioServicioController::class, 'store'])->name('precio-servicio.store');
            Route::get('{codServicio}/edit/{codPrecioServicio}', [PrecioServicioController::class, 'edit'])->name('precio-servicio.edit');
            Route::put('{codServicio}/update/{codPrecioServicio}', [PrecioServicioController::class, 'update'])->name('precio-servicio.update');
            Route::delete('{codServicio}/eliminar/{codPrecioServicio}', [PrecioServicioController::class, 'destroy'])->name('precio-servicio.destroy');
        });
        Route::prefix('promocion')->group(function () {
            Route::get('index', [PromocionController::class, 'index'])->name('promocion.index');
            Route::get('create', [PromocionController::class, 'create'])->name('promocion.create');
            Route::post('store', [PromocionController::class, 'store'])->name('promocion.store');
            Route::get('{codPromocion}', [PromocionController::class, 'show'])->name('promocion.show');
            Route::get('edit/{codPromocion}', [PromocionController::class, 'edit'])->name('promocion.edit');
            Route::put('update/{codPromocion}', [PromocionController::class, 'update'])->name('promocion.update');
            Route::delete('eliminar/{codPromocion}', [PromocionController::class, 'destroy'])->name('promocion.destroy');

            Route::post('toggle-status/{codPromocion}', [PromocionController::class, 'toggleStatus'])->name('promocion.toggle-status');
            Route::get('buscar-servicios', [PromocionController::class, 'buscarServicios'])->name('promocion.buscar-servicios');
            Route::post('calcular-precios', [PromocionController::class, 'calcularPrecios'])->name('promocion.calcular-precios');
        });
        Route::prefix('antecedente-medico')->group(function () {
            Route::get('index/{codUsuario}', [AntecedenteMedicoController::class, 'index'])->name('antecedente-medico.index');
            Route::get('create/{codUsuario}', [AntecedenteMedicoController::class, 'create'])->name('antecedente-medico.create');
            Route::post('store/{codUsuario}', [AntecedenteMedicoController::class, 'store'])->name('antecedente-medico.store');
            Route::get('edit/{codUsuario}/{codAntecedente}', [AntecedenteMedicoController::class, 'edit'])->name('antecedente-medico.edit');
            Route::put('update/{codUsuario}/{codAntecedente}', [AntecedenteMedicoController::class, 'update'])->name('antecedente-medico.update');
            Route::delete('eliminar/{codUsuario}/{codAntecedente}', [AntecedenteMedicoController::class, 'destroy'])->name('antecedente-medico.destroy');
        });
        Route::prefix('calendario')->group(function () {
            Route::get('index/{codServicio}', [CalendarioController::class, 'index'])->name('calendario.index');
            Route::get('create/{codServicio}', [CalendarioController::class, 'create'])->name('calendario.create');
            Route::post('store/{codServicio}', [CalendarioController::class, 'store'])->name('calendario.store');
            Route::get('edit/{codServicio}/{codCalendario}', [CalendarioController::class, 'edit'])->name('calendario.edit');
            Route::put('update/{codServicio}/{codCalendario}', [CalendarioController::class, 'update'])->name('calendario.update');
            Route::patch('update-estado/{codServicio}/{codCalendario}', [CalendarioController::class, 'updateEstado'])->name('calendario.updateEstado');
            Route::delete('eliminar/{codServicio}/{codCalendario}', [CalendarioController::class, 'destroy'])->name('calendario.destroy');
        });

        Route::prefix('evaluacion-fisica')->group(function () {
            Route::get('index/{codUsuario}', [EvaluacionFisicaController::class, 'index'])->name('evaluacion-fisica.index');
            Route::get('create/{codUsuario}', [EvaluacionFisicaController::class, 'create'])->name('evaluacion-fisica.create');
            Route::post('store/{codUsuario}', [EvaluacionFisicaController::class, 'store'])->name('evaluacion-fisica.store');
            Route::get('edit/{codUsuario}/{codEvaluacion}', [EvaluacionFisicaController::class, 'edit'])->name('evaluacion-fisica.edit');
            Route::put('update/{codUsuario}/{codEvaluacion}', [EvaluacionFisicaController::class, 'update'])->name('evaluacion-fisica.update');
            Route::delete('eliminar/{codUsuario}/{codEvaluacion}', [EvaluacionFisicaController::class, 'destroy'])->name('evaluacion-fisica.destroy');
        });
        Route::prefix('membresia')->group(function () {
            Route::get('index', [MembresiaController::class, 'index'])->name('membresias.index');
            Route::get('create', [MembresiaController::class, 'create'])->name('membresias.create');
            Route::post('store', [MembresiaController::class, 'store'])->name('membresias.store');
            Route::get('{codMembresia}', [MembresiaController::class, 'show'])->name('membresias.show');
            Route::delete('eliminar/{codMembresia}', [MembresiaController::class, 'destroy'])->name('membresias.destroy');
            Route::get('precios-servicio/{codServicio}', [MembresiaController::class, 'getPreciosServicio'])->name('membresias.precios-servicio');
            Route::get('cliente', [MembresiaController::class, 'indexCliente'])->name('membresias.cliente');
            Route::get('cliente/{id}', [MembresiaController::class, 'showCliente'])->name('membresias.show-cliente');
            Route::get('filtrar', [MembresiaController::class, 'filtrar'])->name('membresias.filtrar');
        });
        Route::prefix('venta')->group(function () {
            Route::get('index', [VentaController::class, 'index'])->name('ventas.index');
            Route::get('create', [VentaController::class, 'create'])->name('ventas.create');
            Route::post('store', [VentaController::class, 'store'])->name('ventas.store');
            Route::get('{codVenta}', [VentaController::class, 'show'])->name('ventas.show');
            Route::get('edit/{codVenta}', [VentaController::class, 'edit'])->name('ventas.edit');
            Route::put('update/{codVenta}', [VentaController::class, 'update'])->name('ventas.update');
            Route::delete('eliminar/{codVenta}', [VentaController::class, 'destroy'])->name('ventas.destroy');
        });
    });
});
Route::middleware([VisitaPaginaMiddleware::class, VerificarCliente::class])->group(function () {
    Route::middleware(['auth'])->group(function () {

        Route::get('/venta', [VentaController::class, 'indexCliente'])->name('cliente');
        Route::get('/venta/producto/{id}', [VentaController::class, 'showCliente'])->name('tienda.producto');
        Route::get('/venta/categoria/{categoriaId}', [VentaController::class, 'porCategoria'])->name('tienda.categoria');
        Route::get('/venta/buscar', [VentaController::class, 'buscar'])->name('tienda.buscar');
        Route::get('/venta/filtrar', [VentaController::class, 'filtrar'])->name('tienda.filtrar');
        Route::get('/verificar-compra', [VentaController::class, 'detalleCompra'])->name('tienda.detalle-compra');
        Route::post('/procesar-compra', [VentaController::class, 'procesarCompra'])->name('tienda.procesar-compra');

        Route::get('/membresias-cliente', [MembresiaController::class, 'indexCliente'])->name('membresias.cliente');
        Route::get('/membresias-cliente/{id}', [MembresiaController::class, 'showCliente'])->name('membresias.cliente.show');
        Route::get('/membresias/filtrar', [MembresiaController::class, 'filtrar'])->name('membresias.filtrar');
        Route::get('/mis-membresias', [MembresiaController::class, 'misMembresias'])->name('membresias.mis-membresias');
    });
});

Route::middleware([VisitaPaginaMiddleware::class])->group(function () {
    Route::middleware(['auth'])->group(function () {

        Route::get('/menu-options', [MenuController::class, 'getMenuOptions'])->name('menu.options');
        Route::get('/menus', [MenuDinamicoController::class, 'listarMenus'])->name('menus.listar');
        Route::post('/menus', [MenuDinamicoController::class, 'crearMenu'])->name('menus.crear');
        Route::put('/menus/{codMenu}', [MenuDinamicoController::class, 'actualizarMenu'])->name('menus.actualizar');
        Route::delete('/menus/{codMenu}', [MenuDinamicoController::class, 'eliminarMenu'])->name('menus.eliminar');

        Route::get('/menus/{codMenu}/opciones', [MenuDinamicoController::class, 'listarOpciones'])->name('opciones.listar');
        Route::post('/opciones', [MenuDinamicoController::class, 'crearOpcion'])->name('opciones.crear');
        Route::put('/opciones/{codOpcion}', [MenuDinamicoController::class, 'actualizarOpcion'])->name('opciones.actualizar');
        Route::delete('/opciones/{codOpcion}', [MenuDinamicoController::class, 'eliminarOpcion'])->name('opciones.eliminar');

        Route::get('/opciones/{codOpcion}/permisos', [MenuDinamicoController::class, 'listarPermisos'])->name('permisos.listar');
        Route::post('/permisos', [MenuDinamicoController::class, 'crearPermiso'])->name('permisos.crear');
        Route::delete('/permisos/{codPermiso}', [MenuDinamicoController::class, 'eliminarPermiso'])->name('permisos.eliminar');

        Route::get('/permisos/{codPermiso}/tiposUsuario', [MenuDinamicoController::class, 'listarTiposUsuario'])->name('tiposUsuario.listar');
        Route::post('/permisos/{codPermiso}/tiposUsuario', [MenuDinamicoController::class, 'agregarTipoUsuario'])->name('tiposUsuario.agregar');
        Route::delete('/permisos/{codPermiso}/tiposUsuario/{codTipoUsuario}', [MenuDinamicoController::class, 'quitarTipoUsuario'])->name('tiposUsuario.quitar');

        Route::get('/permisos', function () {return Inertia::render('permisos');})->name('permisos');

        Route::get('/tipos-usuario', [TipoUsuarioController::class, 'listarTodos'])->name('tiposUsuario.listarTodos');

        Route::get('/api/visitas', [VisitaController::class, 'obtenerVisitas'])->name('api.visitas');
    });
});
