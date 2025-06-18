<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Envio;
use App\Models\Stock;
use App\Models\Servicio;
use App\Models\Producto;
use App\Models\StockServicio;

class EnvioController extends Controller
{
    public function index()
    {
        $envios = Envio::with('servicio')->paginate(20);
        return view('envios.index', compact('envios'));
    }

    public function toggleRecibido($id)
    {
        $envio = Envio::findOrFail($id);
        $envio->recibido = $envio->recibido == 1 ? 0 : 1;
        $envio->save();

        return redirect()->back()->with('success', 'Estado de recibido actualizado.');
    }

    public function create()
    {
        $productos = Stock::select(
            DB::raw('LOWER(TRIM(producto)) as nombre'),
            DB::raw('SUM(cantidad) as total')
        )
        ->groupBy(DB::raw('LOWER(TRIM(producto))'))
        ->get();

        $servicios = Servicio::all();

        return view('envios.create', compact('productos', 'servicios'));
    }

    public function store(Request $request)
    {
        // Validación de datos recibidos
        $request->validate([
            'producto' => 'required|string',
            'detalle' => 'required|string',
            'cantidad' => 'required|integer|min:1',
            'id_servicios' => 'required|integer|exists:servicios,id_servicios',
        ]);

        // Buscar el producto para obtener su id
        $producto = Producto::where('nombre_producto', $request->producto)->first();
        if (!$producto) {
            return back()->withErrors(['producto' => 'El producto no existe en la tabla productos.']);
        }

        // Validar que exista suficiente stock general
        $total_stock = Stock::where(DB::raw('LOWER(TRIM(producto))'), strtolower(trim($request->producto)))->sum('cantidad');

        if ($total_stock < $request->cantidad) {
            return back()->withErrors(['cantidad' => 'No hay suficiente stock disponible.']);
        }

        // Crear el envío con id_producto e id_servicios
        $envio = new Envio();
        $envio->producto = $request->producto;
        $envio->id_producto = $producto->id_producto; // Asignamos el id del producto
        $envio->detalle = $request->detalle;
        $envio->cantidad = $request->cantidad;
        $envio->id_servicios = $request->id_servicios;
        $envio->recibido = 0;
        $envio->fecha_envio = now();
        $envio->save();

        // Descontar del stock general (tabla Stock)
        $cantidad_a_descontar = $request->cantidad;
        $stocks = Stock::where(DB::raw('LOWER(TRIM(producto))'), strtolower(trim($request->producto)))
            ->orderBy('stock_id')
            ->get();

        foreach ($stocks as $stock) {
            if ($cantidad_a_descontar <= 0) break;

            if ($stock->cantidad > $cantidad_a_descontar) {
                $stock->cantidad -= $cantidad_a_descontar;
                $stock->save();
                $cantidad_a_descontar = 0;
            } else {
                $cantidad_a_descontar -= $stock->cantidad;
                $stock->cantidad = 0;
                $stock->save();
            }
        }

        // Actualizar o insertar en stock_servicio
        $stockServicio = StockServicio::where('id_servicios', $request->id_servicios)
            ->where('id_producto', $producto->id_producto)
            ->first();

        if ($stockServicio) {
            $stockServicio->stock += $request->cantidad;
            $stockServicio->save();
        } else {
            StockServicio::create([
                'id_servicios' => $request->id_servicios,
                'id_producto' => $producto->id_producto,
                'stock' => $request->cantidad,
            ]);
        }

        return redirect()->route('envios.index')->with('success', 'Envío registrado y stock actualizado correctamente.');
    }
}
