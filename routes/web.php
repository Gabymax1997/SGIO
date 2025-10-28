<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockController;
use App\Http\Controllers\EnvioController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\PrestacionController;

Route::get('/', function () {
    return view('template');
})->middleware('auth')->name('dashboard');



//stock

Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
Route::post('/stocks', [StockController::class, 'store'])->name('stocks.store');
Route::delete('/stocks/{id}', [StockController::class, 'destroy'])->name('stocks.destroy');

//envios

Route::get('/envios', [EnvioController::class, 'index'])->name('envios.index');
Route::patch('/envios/{id}/toggle-recibido', [EnvioController::class, 'toggleRecibido'])->name('envios.toggleRecibido');

Route::get('/envios/create', [EnvioController::class, 'create'])->name('envios.create');
Route::post('/envios', [EnvioController::class, 'store'])->name('envios.store');

//servicios

Route::get('/servicios', [ServicioController::class, 'index'])->name('servicios.index');
Route::resource('servicios', \App\Http\Controllers\ServicioController::class);

Route::get('/servicios/{id_servicios}/stock', [ServicioController::class, 'mostrarStock'])->name('servicios.stock');

//prestaciones


Route::resource('prestaciones', PrestacionController::class);

require __DIR__.'/auth.php';
