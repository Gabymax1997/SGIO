<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;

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

    $stocks = $query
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
    public function store(Request $request)
    {
        $request->validate([
    'producto' => 'required|array',
    'producto.*' => 'required|string|max:255',

    'especialidad' => 'required|array',
    'especialidad.*' => 'required|string|max:255',

    'detalle' => 'nullable|array',
    'detalle.*' => 'nullable|string',

    'cantidad' => 'required|array',
    'cantidad.*' => 'required|integer|min:1',

    'fecha_vencimiento' => 'required|array',
    'fecha_vencimiento.*' => 'required|date',

    'nombre' => 'required|string|max:255',
    'cuit' => 'required',
    'fecha' => 'required|date',
    'observaciones' => 'nullable|string',
]);
        foreach ($request->producto as $i => $producto) {

    Stock::create([

        'producto' => $producto,

        'especialidad' => $request->especialidad[$i],

        'detalle' => $request->detalle[$i] ?? '',

        'cantidad' => $request->cantidad[$i],

        'fecha_vencimiento' => $request->fecha_vencimiento[$i],

        // Datos generales
        'nombre' => $request->nombre,
        'cuit' => $request->cuit,
        'fecha' => $request->fecha,
        'observaciones' => $request->observaciones,

    ]);

}

        return redirect()->route('stocks.index')->with('success', 'Producto agregado al stock exitosamente.');
    }

    public function destroy($id)
    {
        $stock = Stock::findOrFail($id);
        $stock->delete();

        return redirect()->route('stocks.index')->with('success', 'Producto eliminado correctamente');
    }
}