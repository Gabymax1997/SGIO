<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockController;
use App\Http\Controllers\EnvioController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\PrestacionController;
use App\Http\Controllers\ActuacionController;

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
Route::get('/servicios', [ServicioController::class, 'index'])->name('servicios.index');
Route::resource('servicios', \App\Http\Controllers\ServicioController::class);
Route::get('/servicios/{id_servicios}/stock', [ServicioController::class, 'mostrarStock'])->name('servicios.stock');

// prestaciones
Route::resource('prestaciones', PrestacionController::class);
Route::get('prestaciones/detalles/{region}/{servicio}/{medico}/{anio}', 
    [PrestacionController::class, 'detalles'])->name('prestaciones.detalles');

// actuaciones - TODAS LAS RUTAS JUNTAS Y SIN DUPLICADOS
Route::resource('actuaciones', ActuacionController::class);
Route::get('/actuaciones/reportes', [ActuacionController::class, 'reportes'])->name('actuaciones.reportes');
Route::get('/actuaciones/exportar-excel', [ActuacionController::class, 'exportExcel'])->name('actuaciones.export.excel');

Route::get('/prestaciones/export', [PrestacionController::class, 'export'])->name('prestaciones.export');

require __DIR__.'/auth.php';