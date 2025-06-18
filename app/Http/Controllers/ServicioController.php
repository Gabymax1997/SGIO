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
                    ->where('destino', $servicioSeleccionado->id_servicios)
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

    $stock = DB::table('envios')
        ->select('producto', DB::raw('SUM(cantidad) as total'))
        ->where('id_servicios', $id_servicios)
        ->groupBy('producto')
        ->get();

    return view('servicios.stock', compact('servicio', 'stock'));
}

}
