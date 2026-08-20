<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Servicio;
use App\Http\Controllers\StockController;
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

    $envios = DB::table('envios')
        ->when($productoId, fn ($query) => $query->where('id_producto', $productoId))
        ->select('id_servicios', DB::raw('SUM(cantidad) as total_enviado'))
        ->groupBy('id_servicios');

    $consumo = DB::table('consumos_prestaciones as cp')
        ->join('prestaciones as p', 'p.codigo', '=', 'cp.codigo_prestacion')
        ->when($productoId, fn ($query) => $query->where('cp.producto_id', $productoId))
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

    return view('template', compact('comparacionPorServicio', 'productos', 'productoId'));
})->name('dashboard');

// stock
Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
Route::get('/stocks/create', [StockController::class, 'create'])->name('stocks.create');
Route::post('/stocks', [StockController::class, 'store'])->name('stocks.store');
Route::delete('/stocks/{id}', [StockController::class, 'destroy'])->name('stocks.destroy');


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
