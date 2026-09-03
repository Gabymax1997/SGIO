<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function create()
    {
        return view('productos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_producto' => 'required|string|max:255|unique:productos,nombre_producto',
        ]);

        Producto::create($validated);

        return redirect()->route('stocks.create')
            ->with('success', 'Producto creado correctamente. Ya puede agregarlo al stock.');
    }
}