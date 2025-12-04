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
        // Obtener productos desde la tabla productos
        $productos = Producto::all();
        
        // Obtener stock disponible para cada producto
        $productosConStock = $productos->map(function($producto) {
            $stockDisponible = Stock::where(DB::raw('LOWER(TRIM(producto))'), strtolower(trim($producto->nombre_producto)))
                ->sum('cantidad');
                
            return (object)[
                'nombre_producto' => $producto->nombre_producto,
                'total' => $stockDisponible
            ];
        });

        $servicios = Servicio::all();

        return view('envios.create', compact('productosConStock', 'servicios'));
    }

    public function store(Request $request)
    {
        // Validar campos del formulario
        $request->validate([
            'id_servicios' => 'required|integer|exists:servicios,id_servicios',
            'productos' => 'required|array|min:1',
            'productos.*.producto' => 'required|string',
            'productos.*.detalle' => 'required|string',
            'productos.*.cantidad' => 'required|integer|min:1',
        ]);

        foreach ($request->productos as $productoData) {
            // Buscar el producto por nombre_producto
            $producto = Producto::where('nombre_producto', $productoData['producto'])->first();

            if (!$producto) {
                return back()->withErrors([
                    'producto' => "El producto '{$productoData['producto']}' no existe en la tabla productos."
                ]);
            }

            // Verificar stock disponible
            $total_stock = Stock::where(DB::raw('LOWER(TRIM(producto))'), strtolower(trim($productoData['producto'])))
                ->sum('cantidad');

            if ($total_stock < $productoData['cantidad']) {
                return back()->withErrors([
                    'cantidad' => "No hay suficiente stock disponible de '{$productoData['producto']}'. Stock actual: {$total_stock}"
                ]);
            }

            // Crear el registro de envío
            $envio = new Envio();
            $envio->producto = $productoData['producto'];
            $envio->id_producto = $producto->id_producto;
            $envio->detalle = $productoData['detalle'];
            $envio->cantidad = $productoData['cantidad'];
            $envio->id_servicios = $request->id_servicios;
            $envio->recibido = 0;
            $envio->fecha_envio = now();
            $envio->save();

            // Descontar del stock general
            $cantidad_a_descontar = $productoData['cantidad'];
            $stocks = Stock::where(DB::raw('LOWER(TRIM(producto))'), strtolower(trim($productoData['producto'])))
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
                $stockServicio->stock += $productoData['cantidad'];
                $stockServicio->save();
            } else {
                StockServicio::create([
                    'id_servicios' => $request->id_servicios,
                    'id_producto' => $producto->id_producto,
                    'stock' => $productoData['cantidad'],
                ]);
            }
        }

        return redirect()->route('envios.index')->with('success', 'Todos los envíos fueron registrados y el stock actualizado correctamente.');
    }
}