<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Servicio;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\EnvioController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\PrestacionController;
use App\Http\Controllers\ActuacionController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\TestExportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ProfileController;

Route::middleware('auth')->group(function () {
Route::get('/', function (\Illuminate\Http\Request $request) {
    $productos = DB::table('productos')
        ->orderBy('nombre_producto')
        ->get(['id_producto', 'nombre_producto']);
    $productoId = $request->integer('producto_id') ?: null;
    $anio = $request->integer('anio', date('Y'));
    $mesDesde = $request->integer('mes_desde');
    $mesHasta = $request->integer('mes_hasta');
    $mesesNombres = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
    ];

    if ($mesDesde && $mesHasta && $mesDesde > $mesHasta) {
        [$mesDesde, $mesHasta] = [$mesHasta, $mesDesde];
    }

    $mesesFiltrados = $mesDesde && $mesHasta
        ? array_slice($mesesNombres, $mesDesde - 1, $mesHasta - $mesDesde + 1, true)
        : array_values($mesesNombres);
    $fechaDesde = $mesDesde ? sprintf('%04d-%02d-01', $anio, $mesDesde) : null;
    $fechaHasta = $mesHasta ? date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $anio, $mesHasta))) : null;
    $regionId = $request->integer('region_id') ?: null;
    $servicioId = $request->integer('servicio_id') ?: null;
    $productoNombre = $productoId
        ? $productos->firstWhere('id_producto', $productoId)?->nombre_producto
        : null;

    $envios = DB::table('envios')
        ->join('servicios as es', 'es.id_servicios', '=', 'envios.id_servicios')
        ->when($productoId, fn ($query) => $query->where('envios.id_producto', $productoId))
        ->when($productoNombre, fn ($query) => $query->where('envios.producto', $productoNombre))
        ->when($fechaDesde, fn ($query) => $query->whereBetween('envios.fecha_envio', [$fechaDesde, $fechaHasta]))
        ->when($regionId, fn ($query) => $query->where('es.id_regiones', $regionId))
        ->when($servicioId, fn ($query) => $query->where('envios.id_servicios', $servicioId))
        ->select('envios.id_servicios', DB::raw('SUM(envios.cantidad) as total_enviado'))
        ->groupBy('envios.id_servicios');

    $consumo = DB::table('consumos_prestaciones as cp')
        ->join('prestaciones as p', 'p.codigo', '=', 'cp.codigo_prestacion')
        ->join('servicios as ps', 'ps.id_servicios', '=', 'p.servicio_id')
        ->when($productoId, fn ($query) => $query->where('cp.producto_id', $productoId))
        ->when($mesDesde && $mesHasta, fn ($query) => $query->where('p.anio', $anio)->whereIn('p.mes', $mesesFiltrados))
        ->when(!$mesDesde || !$mesHasta, fn ($query) => $query->where('p.anio', $anio))
        ->when($regionId, fn ($query) => $query->where('ps.id_regiones', $regionId))
        ->when($servicioId, fn ($query) => $query->where('p.servicio_id', $servicioId))
        ->select('p.servicio_id', DB::raw('SUM(cp.cantidad * p.cantidad) as total_consumido'))
        ->groupBy('p.servicio_id');

    $comparacionPorServicio = DB::table('servicios as s')
        ->leftJoinSub($envios, 'e', 'e.id_servicios', '=', 's.id_servicios')
        ->leftJoinSub($consumo, 'p', 'p.servicio_id', '=', 's.id_servicios')
        ->select(
            's.id_servicios',
            's.nombre as servicio',
            DB::raw('COALESCE(e.total_enviado, 0) as total_enviado'),
            DB::raw('COALESCE(p.total_consumido, 0) as total_consumido')
        )
        ->orderByDesc(DB::raw('COALESCE(e.total_enviado, 0)'))
        ->get();

    $regiones = DB::table('regiones')->orderBy('numero')->get(['id_regiones', 'numero']);
    $servicios = DB::table('servicios')->orderBy('nombre')->get(['id_servicios', 'nombre']);

    return view('template', compact(
        'comparacionPorServicio', 'productos', 'productoId', 'anio', 'mesDesde',
        'mesHasta', 'regionId', 'servicioId', 'regiones', 'servicios'
    ));
})->name('dashboard');

// stock
Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
Route::get('/stocks/create', [StockController::class, 'create'])->name('stocks.create');
Route::post('/stocks', [StockController::class, 'store'])->name('stocks.store');
Route::get('/stocks/{stock}/detalle', [StockController::class, 'detalle'])->name('stocks.detalle');
Route::delete('/stocks/{id}', [StockController::class, 'destroy'])->name('stocks.destroy');

// productos
Route::get('/productos/create', [ProductoController::class, 'create'])->name('productos.create');
Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');


// envios
Route::get('/envios', [EnvioController::class, 'index'])->name('envios.index');
Route::patch('/envios/{id}/toggle-recibido', [EnvioController::class, 'toggleRecibido'])->name('envios.toggleRecibido');
Route::get('/envios/create', [EnvioController::class, 'create'])->name('envios.create');
Route::post('/envios', [EnvioController::class, 'store'])->name('envios.store');
Route::get('/envios/{cabecera}/detalle', [EnvioController::class, 'detalle'])
    ->name('envios.detalle');
Route::get('/envios/{cabecera}/pdf', [EnvioController::class, 'detallePdf'])
    ->name('envios.detalle.pdf');

// servicios
Route::resource('servicios', ServicioController::class);
Route::get('/servicios/{id_servicios}/stock', [ServicioController::class, 'mostrarStock'])->name('servicios.stock');
Route::get('/servicios/{id_servicios}/stock/pdf', [ServicioController::class, 'exportarStockPdf'])->name('servicios.stock.pdf');

// médicos
Route::get('/medicos/{id_medico}', [MedicoController::class, 'show'])->name('medicos.show');
Route::patch('/medicos/{id_medico}/toggle-estado', [MedicoController::class, 'toggleEstado'])->name('medicos.toggle-estado');

// EXPORTACIONES - RUTAS CRÍTICAS
// Deben ir antes del Route::resource('prestaciones') porque "export-reporte"
// y "export-excel" pueden ser interpretados como IDs del recurso.
Route::get('/prestaciones/export-excel', [ExportController::class, 'exportExcel'])->name('prestaciones.export.excel');
Route::get('/prestaciones/export-reporte', [ExportController::class, 'exportReporteConsolidado'])->name('prestaciones.export.reporte');

// prestaciones
Route::resource('prestaciones', PrestacionController::class);
Route::get('/prestaciones/detalles/{region}/{servicio}/{medico}/{anio}', 
    [PrestacionController::class, 'detalles'])->name('prestaciones.detalles');

// actuaciones
Route::resource('actuaciones', ActuacionController::class);
Route::get('/actuaciones/reportes', [ActuacionController::class, 'reportes'])->name('actuaciones.reportes');
Route::get('/actuaciones/exportar-excel', [ActuacionController::class, 'exportExcel'])->name('actuaciones.export.excel');

Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/usuarios', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/usuarios', [AdminUserController::class, 'store'])->name('users.store');
    Route::put('/usuarios/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/usuarios/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});

Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';
