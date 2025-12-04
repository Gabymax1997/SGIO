<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::paginate(20);
        
        $totalesPorProducto = DB::table('stocks')
            ->select('producto', DB::raw('SUM(cantidad) as total'))
            ->groupBy('producto')
            ->get();
            
        // Obtener productos desde la tabla productos usando nombre_producto
        $productos = DB::table('productos')->get();
        
        return view('stocks.index', compact('stocks', 'totalesPorProducto', 'productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto' => 'required|string|max:255',
            'detalle' => 'nullable|string',
            'cantidad' => 'required|integer|min:1',
            'fecha_vencimiento' => 'required|date',
        ]);

        Stock::create([
            'producto' => $request->producto,
            'detalle' => $request->detalle ?? '', // Si es NULL, usar string vacío
            'cantidad' => $request->cantidad,
            'fecha_vencimiento' => $request->fecha_vencimiento,
        ]);

        return redirect()->route('stocks.index')->with('success', 'Producto agregado al stock exitosamente.');
    }

    public function destroy($id)
    {
        $stock = Stock::findOrFail($id);
        $stock->delete();

        return redirect()->route('stocks.index')->with('success', 'Producto eliminado correctamente');
    }
}