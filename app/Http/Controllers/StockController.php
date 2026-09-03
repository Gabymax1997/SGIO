<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use App\Models\StockCabecera;

class StockController extends Controller
{
    public function index(Request $request)
{
    $query = Stock::query();

    if ($request->filled('especialidad')) {
        $query->where('especialidad', $request->especialidad);
    }

    if ($request->filled('producto')) {
        $query->where('producto', 'like', '%' . $request->producto . '%');
    }

    if ($request->filled('nombre')) {
        $query->where('nombre', 'like', '%' . $request->nombre . '%');
    }

    if ($request->filled('cuit')) {
        $query->where('cuit', $request->cuit);
    }

    if ($request->filled('fecha')) {
        $query->whereDate('fecha', $request->fecha);
    }

    if ($request->filled('fecha_vencimiento')) {
        $query->whereDate('fecha_vencimiento', $request->fecha_vencimiento);
    }

    $stockIds = (clone $query)
        ->whereNotNull('id_stock_cabecera')
        ->selectRaw('MAX(stocks.stock_id) as stock_id')
        ->groupBy('id_stock_cabecera');

    $stocks = Stock::whereIn('stock_id', $stockIds)
        ->orderBy('stock_id', 'desc')
        ->paginate(20)
        ->appends($request->query());

    $totalesPorProducto = DB::table('stocks')
        ->select('producto', DB::raw('SUM(cantidad) as total'))
        ->groupBy('producto')
        ->get();

    $productos = DB::table('productos')->get();

    return view('stocks.index', compact(
        'stocks',
        'totalesPorProducto',
        'productos'
    ));
}
public function create()
{
    $productos = DB::table('productos')->get();

    return view('stocks.create', compact('productos'));
}

public function detalle(Stock $stock)
{
    $stocks = Stock::query()
        ->where('id_stock_cabecera', $stock->id_stock_cabecera)
        ->orderBy('stock_id')
        ->get();

    return view('stocks.detalle', compact('stock', 'stocks'));
}

    public function store(Request $request)
    {
        $request->validate([
    'productos' => 'required|array|min:1',
    'productos.*.producto' => 'required|string|max:255',
    'productos.*.especialidad' => 'required|string|max:255',
    'productos.*.detalle' => 'nullable|string',
    'productos.*.cantidad' => 'required|integer|min:1',
    'productos.*.fecha_vencimiento' => 'nullable|date',

    'nombre' => 'nullable|string|max:255',
    'cuit' => 'nullable',
    'fecha' => 'required|date',
    'observaciones' => 'nullable|string',
]);
        $stockIds = [];
        foreach ($request->productos as $productoData) {

    $stock = Stock::create([

        'producto' => $productoData['producto'],

        'especialidad' => $productoData['especialidad'],

        'detalle' => $productoData['detalle'] ?? '',

        'cantidad' => $productoData['cantidad'],

        'fecha_vencimiento' => $productoData['fecha_vencimiento'] ?? null,

        // Datos generales
        'nombre' => $request->nombre,
        'cuit' => $request->cuit,
        'fecha' => $request->fecha,
        'observaciones' => $request->observaciones,
    ]);
            $stockIds[] = $stock->stock_id;

}

        $cabecera = StockCabecera::create(['stock_id' => $stockIds[0]]);
        Stock::whereIn('stock_id', $stockIds)
            ->update(['id_stock_cabecera' => $cabecera->id_stock_cabecera]);

        return redirect()->route('stocks.index')->with('success', 'Producto agregado al stock exitosamente.');
    }

    public function destroy($id)
    {
        $stock = Stock::findOrFail($id);
        $stock->delete();

        return redirect()->route('stocks.index')->with('success', 'Producto eliminado correctamente');
    }
}