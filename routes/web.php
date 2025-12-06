<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockController;
use App\Http\Controllers\EnvioController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\PrestacionController;
use App\Http\Controllers\ActuacionController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\TestExportController;

Route::get('/', function () {
    return view('template');
})->middleware('auth')->name('dashboard');

// stock
Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
Route::post('/stocks', [StockController::class, 'store'])->name('stocks.store');
Route::delete('/stocks/{id}', [StockController::class, 'destroy'])->name('stocks.destroy');

// envios
Route::get('/envios', [EnvioController::class, 'index'])->name('envios.index');
Route::patch('/envios/{id}/toggle-recibido', [EnvioController::class, 'toggleRecibido'])->name('envios.toggleRecibido');
Route::get('/envios/create', [EnvioController::class, 'create'])->name('envios.create');
Route::post('/envios', [EnvioController::class, 'store'])->name('envios.store');

// servicios
Route::resource('servicios', ServicioController::class);
Route::get('/servicios/{id_servicios}/stock', [ServicioController::class, 'mostrarStock'])->name('servicios.stock');

// prestaciones
Route::resource('prestaciones', PrestacionController::class);
Route::get('/prestaciones/detalles/{region}/{servicio}/{medico}/{anio}', 
    [PrestacionController::class, 'detalles'])->name('prestaciones.detalles');

// actuaciones
Route::resource('actuaciones', ActuacionController::class);
Route::get('/actuaciones/reportes', [ActuacionController::class, 'reportes'])->name('actuaciones.reportes');
Route::get('/actuaciones/exportar-excel', [ActuacionController::class, 'exportExcel'])->name('actuaciones.export.excel');

// EXPORTACIONES - RUTAS CRÍTICAS
Route::get('/prestaciones/export-excel', [ExportController::class, 'exportExcel'])->name('prestaciones.export.excel');
Route::get('/prestaciones/export-reporte', [ExportController::class, 'exportReporteConsolidado'])->name('prestaciones.export.reporte');



require __DIR__.'/auth.php';