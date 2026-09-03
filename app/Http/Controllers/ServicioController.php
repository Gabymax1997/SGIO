<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use App\Models\Region;
use App\Models\Medico;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServicioController extends Controller
{
    public function create()
    {
        $regiones = Region::orderBy('numero')->get();
        $servicios = Servicio::orderBy('nombre')->get();

        return view('servicios.create', compact('regiones', 'servicios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'modo' => ['required', 'in:existente,nuevo'],
            'id_regiones' => ['required', 'integer', 'exists:regiones,id_regiones'],
            'servicio_existente_id' => ['nullable', 'required_if:modo,existente', 'integer', 'exists:servicios,id_servicios'],
            'nombre_servicio' => ['nullable', 'required_if:modo,nuevo', 'string', 'max:255'],
            'director' => ['nullable', 'string', 'max:255'],
            'localidad' => ['nullable', 'string', 'max:255'],
            'medicos' => ['required', 'array', 'min:1'],
            'medicos.*.nombre' => ['required', 'string', 'max:255'],
            'medicos.*.apellido' => ['required', 'string', 'max:255'],
            'medicos.*.dni' => ['nullable', 'string', 'max:30'],
            'medicos.*.situacion_revista' => ['nullable', 'string', 'max:255'],
            'medicos.*.observaciones' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            if ($validated['modo'] === 'nuevo') {
                $servicio = Servicio::create([
                    'nombre' => $validated['nombre_servicio'],
                    'director' => $validated['director'] ?? null,
                    'localidad' => $validated['localidad'] ?? null,
                    'id_regiones' => $validated['id_regiones'],
                ]);
            } else {
                $servicio = Servicio::findOrFail($validated['servicio_existente_id']);

                if ((int) $servicio->id_regiones !== (int) $validated['id_regiones']) {
                    abort(422, 'El servicio seleccionado no pertenece a la región indicada.');
                }
            }

            foreach ($validated['medicos'] as $datosMedico) {
                $medico = Medico::create([
                    'nombre' => $datosMedico['nombre'],
                    'apellido' => $datosMedico['apellido'],
                    'dni' => $datosMedico['dni'] ?? null,
                    'id_regiones' => $validated['id_regiones'],
                    'situacion_revista' => $datosMedico['situacion_revista'] ?? null,
                    'estado' => true,
                    'observaciones' => $datosMedico['observaciones'] ?? null,
                ]);

                $servicio->medicos()->attach($medico->id_medico);
            }
        });

        return redirect()->route('servicios.index')
            ->with('success', 'Servicio y médicos registrados correctamente.');
    }

    public function index()
    {
        // Cargar regiones con servicios y sus médicos
        $regiones = Region::with(['servicios' => function($query) {
            $query->with(['medicos' => function($q) {
                $q->orderBy('nombre', 'asc');
            }])->orderBy('nombre', 'asc');
        }])->orderBy('id_regiones', 'asc')->get();
        
        // Agrupar datos
        $serviciosPorRegion = [];
        $totalServicios = 0;
        $totalMedicosAsignados = 0;
        $totalRegiones = 0;
        
        foreach ($regiones as $region) {
            if ($region->servicios->count() > 0) {
                $serviciosConMedicos = [];
                
                foreach ($region->servicios as $servicio) {
                    $cantidadMedicos = $servicio->medicos->count();
                    $totalMedicosAsignados += $cantidadMedicos;
                    
                    $serviciosConMedicos[] = [
                        'servicio' => $servicio,
                        'cantidad_medicos' => $cantidadMedicos,
                        'medicos' => $servicio->medicos
                    ];
                }
                
                $serviciosPorRegion[] = [
                    'region' => $region,
                    'servicios' => $serviciosConMedicos,
                    'cantidad_servicios' => $region->servicios->count()
                ];
                $totalServicios += $region->servicios->count();
                $totalRegiones++;
            }
        }
        
        return view('servicios.index', compact(
            'serviciosPorRegion', 
            'totalServicios', 
            'totalRegiones',
            'totalMedicosAsignados'
        ));
    }
    
    public function mostrarStock($id_servicios)
    {
        $servicio = Servicio::findOrFail($id_servicios);
        $resultado = $this->obtenerStock($id_servicios);

        return view('servicios.stock', compact('servicio', 'resultado'));
    }

    public function exportarStockPdf($id_servicios)
    {
        $servicio = Servicio::findOrFail($id_servicios);
        $resultado = $this->obtenerStock($id_servicios);
        $pdf = Pdf::loadView('servicios.stock_pdf', compact('servicio', 'resultado'));

        return $pdf->download('stock-' . str($servicio->nombre)->slug() . '.pdf');
    }

    private function obtenerStock($id_servicios)
    {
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
            ->join('productos as pr', 'pr.id_producto', '=', 'e.id_producto')
            ->mergeBindings($stock)
            ->mergeBindings($consumo)
            ->select('e.id_producto', 'pr.nombre_producto', 'e.id_servicios', 
                    DB::raw('e.total_enviado - COALESCE(c.total_consumido, 0) as stock_real'))
            ->get();

        return $resultado;
    }
}
