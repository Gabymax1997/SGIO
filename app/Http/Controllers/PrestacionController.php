<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Prestacion;
use App\Models\Servicio;
use App\Models\Producto;

class PrestacionController extends Controller
{
    public function index()
    {
        $prestaciones = Prestacion::with('servicio')->paginate(10);
        return view('prestaciones.index', compact('prestaciones'));
    }

    public function create()
    {
        $servicios = Servicio::all();
        return view('prestaciones.create', compact('servicios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string',
            'cantidad' => 'required|integer|min:1',
            'servicio_id' => 'required|exists:servicios,id_servicios',
            'mes' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            // Guardar la prestación
            $prestacion = Prestacion::create([
                'codigo' => $request->codigo,
                'cantidad' => $request->cantidad,
                'servicio_id' => $request->servicio_id,
                'mes' => $request->mes,
            ]);

            // Buscar los consumos asociados al código
            $consumos = DB::table('consumos_prestaciones')
                ->where('codigo_prestacion', $request->codigo)
                ->get();



            foreach ($consumos as $consumo) {
                
                $cantidad_a_descontar = $consumo->cantidad * $request->cantidad;

                // Verificamos que haya suficiente stock
                $stock = DB::table('stock_servicio')
                    ->where('id_servicios', $request->servicio_id)
                    ->where('id_producto', $consumo->producto_id)
                    ->first();

                if (!$stock || $stock->stock < $cantidad_a_descontar) {
                    DB::rollBack();
                    return back()->withErrors([
                        'stock' => 'No hay suficiente stock de ' . optional(Producto::find($consumo->producto_id))->nombre_producto . ' en el servicio.',
                    ]);
                }

                // Descontar el stock
                DB::table('stock_servicio')
                    ->where('id_servicios', $request->servicio_id)
                    ->where('id_producto', $consumo->producto_id)
                    ->decrement('stock', $cantidad_a_descontar);
            }

            DB::commit();
            return redirect()->route('prestaciones.index')->with('success', 'Prestación registrada y stock descontado.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Ocurrió un error: ' . $e->getMessage()]);
        }
        
    }
}
