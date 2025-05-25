<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;
class StockController extends Controller
{
    public function index()
    {
         $stocks = DB::table('stocks')->paginate(20); // muestra 20 por página
 // o Stock::all() si usas modelo Eloquent
    return view('stocks.index', compact('stocks'));
    }//

public function store(Request $request)
{
    $request->validate([
        'producto' => 'required|string|max:255',
        'detalle' => 'nullable|string',
        'cantidad' => 'required|integer|min:0',
        'fecha_vencimiento' => 'required|date',
    ]);

    Stock::create([
        'producto' => $request->producto,
        'detalle' => $request->detalle,
        'cantidad' => $request->cantidad,
        'fecha_vencimiento' => $request->fecha_vencimiento,
    ]);

    return redirect()->route('stocks.index');
}


}


