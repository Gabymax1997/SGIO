<?php

use Illuminate\Support\Facades\Route;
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
Route::get('/', function () {
    return view('template');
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
