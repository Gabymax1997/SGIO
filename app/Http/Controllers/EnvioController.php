<?php

namespace App\Http\Controllers;
use App\Models\Envios;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Envio;
use App\Models\Stock;

class EnvioController extends Controller
{
    public function index()
{
    $envios = DB::table('envios')->paginate(20); // paginación
    return view('envios.index', compact('envios'));
}
public function toggleRecibido($id)
{
    $envios = Envio::findOrFail($id);
    $envios->recibido = $envios->recibido == 1 ? 0 : 1;
    $envios->save();

    return redirect()->back()->with('success', 'Estado de recibido actualizado.');
}
 

public function create()
{
    $productos = Stock::all();
    return view('envios.create', compact('productos'));
}

public function store(Request $request)
{
    // Validar datos
    $request->validate([
        'producto' => 'required|string',
        'detalle' => 'required|string',
        'cantidad' => 'required|integer|min:1',
        'destino' => 'required|string',
    ]);

    // Buscar el stock del producto
    $stock = Stock::where('producto', $request->producto)->first();

    if (!$stock) {
        return back()->withErrors(['producto' => 'Producto no encontrado en stock.']);
    }

    if ($stock->cantidad < $request->cantidad) {
        return back()->withErrors(['cantidad' => 'No hay suficiente stock disponible.']);
    }

    // Crear envío
    $envio = new Envio();
    $envio->producto = $request->producto;
    $envio->detalle = $request->detalle;
    $envio->cantidad = $request->cantidad;
    $envio->destino = $request->destino;
    $envio->recibido = 0; // Por defecto no recibido
    $envio->fecha_envio = now();
    $envio->save();

    // Restar del stock
    $stock->cantidad -= $request->cantidad;
    $stock->save();

    return redirect()->route('envios.index')->with('success', 'Envío agregado y stock actualizado.');
}

}
