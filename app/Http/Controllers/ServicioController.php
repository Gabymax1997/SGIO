<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServicioController extends Controller
{
    public function index(Request $request)
    {
        // Obtenemos todos los servicios para el listado
        $servicios = Servicio::all();

        $stock = null;
        $servicioSeleccionado = null;

        // Si se seleccionó un servicio (por ID)
        if ($request->has('servicio_id')) {
            // Buscamos por el campo correcto: id_servicios
            $servicioSeleccionado = Servicio::where('id_servicios', $request->servicio_id)->first();

            if ($servicioSeleccionado) {
                // Consultamos el stock por ese destino (id_servicios)
                $stock = DB::table('envios')
                    ->select('producto', DB::raw('SUM(cantidad) as total'))
                    ->where('id_servicios', $servicioSeleccionado->id_servicios)
                    ->groupBy('producto')
                    ->get();
            }
        }

        // Devolvemos todo a la vista
        return view('servicios.index', compact('servicios', 'stock', 'servicioSeleccionado'));
    }
   public function mostrarStock($id_servicios)
{
    $servicio = Servicio::findOrFail($id_servicios);

    $stock = DB::table('envios as e')
        ->select('e.id_producto', DB::raw('SUM(e.cantidad) as total_enviado'), 'e.id_servicios')
        ->where('e.id_servicios', $id_servicios)
        ->groupBy('e.id_servicios', 'e.id_producto');

    $consumo = DB::table('consumos_prestaciones as cp')
        ->join('prestaciones as p', 'p.codigo', '=', 'cp.codigo_prestacion')
        ->select('p.servicio_id', 'cp.producto_id', DB::raw('SUM(cp.cantidad * p.cantidad) as total_consumido'))
        ->groupBy('p.servicio_id', 'cp.producto_id');

    $resultado = DB::table(DB::raw("({$stock->toSql()}) as e"))
        ->leftJoin(DB::raw("({$consumo->toSql()}) as c"), function($join) {
            $join->on('c.servicio_id', '=', 'e.id_servicios')
                 ->on('c.producto_id', '=', 'e.id_producto');
        })
        ->join('productos as pr', 'pr.id_producto', '=', 'e.id_producto') // ⬅️ join para traer el nombre
        ->mergeBindings($stock)
        ->mergeBindings($consumo)
        ->select('e.id_producto', 'pr.nombre_producto', 'e.id_servicios', DB::raw('e.total_enviado - COALESCE(c.total_consumido, 0) as stock_real'))
        ->get();

    return view('servicios.stock', compact('servicio', 'resultado'));
}



}
/* $servicio = Servicio::findOrFail($id_servicios);

    $stock = DB::table('envios')
        ->select('producto', DB::raw('SUM(cantidad) as total'))
        ->where('id_servicios', $id_servicios)
        ->groupBy('producto')
        ->get();

    return view('servicios.stock', compact('servicio', 'stock'));*/