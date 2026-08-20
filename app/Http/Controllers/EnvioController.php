<?php

namespace App\Http\Controllers;

use App\Models\Envio;
use App\Models\EnvioCabecera;
use App\Models\Producto;
use App\Models\Servicio;
use App\Models\Stock;
use App\Models\StockServicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class EnvioController extends Controller
{
    public static function comprobanteRules(): array
    {
        return [
            'required',
            'string',
            'max:50',
            'regex:/^[0-9]+$/',
            'min:1',
        ];
    }

    public function index(Request $request)
    {
        $cabeceras = EnvioCabecera::with('servicio')
            ->when($request->filled('nro_comprobante'), function ($query) use ($request) {
                $query->where('nro_comprobante', $request->nro_comprobante);
            })
            ->when($request->filled('id_servicio'), function ($query) use ($request) {
                $query->where('id_servicio', $request->id_servicio);
            })
            ->when($request->filled('recibido'), function ($query) use ($request) {
                $query->where('recibido', $request->recibido);
            })
            ->when($request->filled('fecha_desde'), function ($query) use ($request) {
                $query->whereDate('fecha_envio', '>=', $request->fecha_desde);
            })
            ->when($request->filled('fecha_hasta'), function ($query) use ($request) {
                $query->whereDate('fecha_envio', '<=', $request->fecha_hasta);
            })
            ->orderByDesc('fecha_envio')
            ->orderByDesc('id_envio')
            ->paginate(20);

        $servicios = Servicio::orderBy('nombre')->get();

        return view('envios.index', compact('cabeceras', 'servicios'));
        //$envios = Envio::with('servicio')->paginate(20);

        //return view('envios.index', compact('envios'));
    }

    public function toggleRecibido($id)
    {
        $cabecera = EnvioCabecera::findOrFail($id);
        $cabecera->recibido = $cabecera->recibido ? 0 : 1;
        $cabecera->save();

        return redirect()->back()->with('success', 'Estado de recibido actualizado.');
    }

    public function create()
    {
        $productos = Producto::all();

        $productosConStock = $productos->map(function ($producto) {
            $stockDisponible = Stock::where(
                DB::raw('LOWER(TRIM(producto))'),
                strtolower(trim($producto->nombre_producto))
            )->sum('cantidad');

            return (object) [
                'nombre_producto' => $producto->nombre_producto,
                'total' => $stockDisponible,
            ];
        });

        $servicios = Servicio::all();

        return view('envios.create', compact('productosConStock', 'servicios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_servicios' => 'required|integer|exists:servicios,id_servicios',
            'productos' => 'required|array|min:1',
            'productos.*.producto' => 'required|string',
            'productos.*.detalle' => 'nullable|string',
            'productos.*.cantidad' => 'required|integer|min:1',
            'nro_comprobante' => self::comprobanteRules(),
            'fecha_pedido' => 'required|date',
            'observaciones' => 'nullable|string|max:255',
        ]);

        // Validar todo el envío antes de generar la cabecera.
        foreach ($request->productos as $productoData) {
            $producto = Producto::where('nombre_producto', $productoData['producto'])->first();

            if (!$producto) {
                return back()->withErrors([
                    'producto' => "El producto '{$productoData['producto']}' no existe en la tabla productos.",
                ]);
            }

            $totalStock = Stock::where(
                DB::raw('LOWER(TRIM(producto))'),
                strtolower(trim($productoData['producto']))
            )->sum('cantidad');

            if ($totalStock < $productoData['cantidad']) {
                return back()->withErrors([
                    'cantidad' => "No hay suficiente stock disponible de '{$productoData['producto']}'. Stock actual: {$totalStock}",
                ]);
            }
        }

        $cabecera = EnvioCabecera::create([
            'nro_comprobante' => $request->nro_comprobante,
            'fecha_envio' => now()->toDateString(),
            'id_servicio' => $request->id_servicios,
            'recibido' => 0,
            'observaciones' => $request->observaciones ?? '',
        ]);

        foreach ($request->productos as $productoData) {
            $producto = Producto::where(
                'nombre_producto',
                $productoData['producto']
            )->first();

            if (!$producto) {
                return back()->withErrors([
                    'producto' => "El producto '{$productoData['producto']}' no existe en la tabla productos.",
                ]);
            }

            $totalStock = Stock::where(
                DB::raw('LOWER(TRIM(producto))'),
                strtolower(trim($productoData['producto']))
            )->sum('cantidad');

            if ($totalStock < $productoData['cantidad']) {
                return back()->withErrors([
                    'cantidad' => "No hay suficiente stock disponible de '{$productoData['producto']}'. Stock actual: {$totalStock}",
                ]);
            }

            $envio = new Envio();
            $envio->producto = $productoData['producto'];
            $envio->id_producto = $producto->id_producto;
            $envio->detalle = $productoData['detalle'];
            $envio->cantidad = $productoData['cantidad'];
            $envio->id_servicios = $request->id_servicios;
            $envio->envio_id = $cabecera->id_envio;
            $envio->recibido = 0;
            $envio->fecha_envio = now();
            $envio->fecha_pedido = $request->fecha_pedido;
            $envio->save();

            $cantidadADescontar = $productoData['cantidad'];

            $stocks = Stock::where(
                DB::raw('LOWER(TRIM(producto))'),
                strtolower(trim($productoData['producto']))
            )->orderBy('stock_id')->get();

            foreach ($stocks as $stock) {
                if ($cantidadADescontar <= 0) {
                    break;
                }

                if ($stock->cantidad > $cantidadADescontar) {
                    $stock->cantidad -= $cantidadADescontar;
                    $cantidadADescontar = 0;
                } else {
                    $cantidadADescontar -= $stock->cantidad;
                    $stock->cantidad = 0;
                }

                $stock->save();
            }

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

        return redirect()
            ->route('envios.index')
            ->with('success', 'Todos los envíos fueron registrados y el stock actualizado correctamente.');
    }

    public function detalle(EnvioCabecera $cabecera)
    {
        $envios = Envio::where('envio_id', $cabecera->id_envio)
            ->orderBy('id')
            ->get();

        $fechaEnvio = $envios->first()?->fecha_envio;
        $fechaPedido = $envios->first()?->fecha_pedido;

        return view('envios.detalle', compact('cabecera', 'envios', 'fechaEnvio', 'fechaPedido'));
    }

    public function detallePdf(EnvioCabecera $cabecera)
    {
        $envios = Envio::where('envio_id', $cabecera->id_envio)
            ->orderBy('id')
            ->get();

        $fechaPedido = $envios->first()?->fecha_pedido;
        $servicio = $cabecera->servicio;
        $usuario = auth()->user()->name ?? 'Por sistema';

        $pdf = Pdf::loadView('envios.pdf_detalle', compact('cabecera', 'envios', 'fechaPedido', 'servicio', 'usuario'));

        $fileName = 'remito_envio_' . ($cabecera->nro_comprobante ?? $cabecera->id_envio) . '.pdf';

        return $pdf->download($fileName);
    }
}

