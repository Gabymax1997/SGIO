<?php

namespace App\Http\Controllers;

use App\Models\Prestacion;
use App\Models\Servicio;
use App\Models\Medico;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\PrestacionesExport;
use Maatwebsite\Excel\Facades\Excel;


class PrestacionController extends Controller
{
    public function index(Request $request)
    {
        $anioFiltro = $request->filled('anio') ? $request->anio : date('Y');
        
        // Obtener datos agrupados por región, servicio, médico y mes
        $datosAgrupados = $this->obtenerDatosAgrupados($anioFiltro, $request);
        
        // Totales para las cards
        $totalCantidad = Prestacion::where('anio', $anioFiltro)->sum('cantidad');
        $totalServicios = Prestacion::where('anio', $anioFiltro)->distinct('servicio_id')->count();
        $promedioMensual = $this->calcularPromedioMensual($anioFiltro);
        
        $servicios = Servicio::all();
        $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 
                 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        
        // Definir categorías de códigos
        $categorias = $this->obtenerCategorias();
        
        return view('prestaciones.index', compact(
            'datosAgrupados', 
            'totalCantidad', 
            'totalServicios', 
            'promedioMensual', 
            'anioFiltro', 
            'servicios',
            'meses',
            'categorias'
        ));
    }

    /**
     * Definir categorías de códigos
     */
    private function obtenerCategorias()
{
    return [
        'consultas' => [
            'nombre' => 'Consultas',
            'codigos' => ['1.1', '1.2', '1.4'],
            'color' => 'success'  // Verde para consultas
        ],
        'operatorias' => [
            'nombre' => 'Operatorias',
            'codigos' => ['2.1', '2.2', '2.3', '2.4'],
            'color' => 'primary'
        ],
        'tra' => [
            'nombre' => 'TRA',
            'codigos' => ['2.0'],
            'color' => 'info'
        ],
        'exodoncias' => [
            'nombre' => 'Exodoncias',
            'codigos' => ['10.1'],
            'color' => 'warning'
        ]
    ];
}

    /**
     * Obtener categoría de un código
     */
    private function obtenerCategoriaPorCodigo($codigo)
    {
        $categorias = $this->obtenerCategorias();
        
        foreach ($categorias as $key => $categoria) {
            if (in_array($codigo, $categoria['codigos'])) {
                return $key;
            }
        }
        
        return 'otros';
    }

    /**
     * Obtener datos agrupados para la vista tipo Excel
     */
    private function obtenerDatosAgrupados($anio, $request)
    {
        $query = Prestacion::with(['servicio', 'medico'])
            ->where('anio', $anio);
        
        // Aplicar filtros
        if ($request->filled('region')) {
            $query->where('region', $request->region);
        }
        
        if ($request->filled('mes')) {
            $query->where('mes', $request->mes);
        }
        
        if ($request->filled('servicio')) {
            $query->whereHas('servicio', function($q) use ($request) {
                $q->where('nombre', $request->servicio);
            });
        }
        
        $prestaciones = $query->get();
        
        // Agrupar datos por categorías
        $agrupados = [];
        $categorias = $this->obtenerCategorias();
        
        foreach ($prestaciones as $prestacion) {
            $region = $prestacion->region;
            $servicio = $prestacion->servicio->nombre ?? 'Sin servicio';
            $medico = $prestacion->medico->nombre . ' ' . $prestacion->medico->apellido;
            $mes = $prestacion->mes;
            $codigo = (string)$prestacion->codigo;
            $cantidad = $prestacion->cantidad;
            $categoria = $this->obtenerCategoriaPorCodigo($codigo);
            
            if (!isset($agrupados[$region])) {
                $agrupados[$region] = [];
            }
            
            if (!isset($agrupados[$region][$servicio])) {
                $agrupados[$region][$servicio] = [];
            }
            
            if (!isset($agrupados[$region][$servicio][$medico])) {
                $agrupados[$region][$servicio][$medico] = [
                    'medico_id' => $prestacion->id_medico,
                    'meses' => []
                ];
            }
            
            if (!isset($agrupados[$region][$servicio][$medico]['meses'][$mes])) {
                // Inicializar todas las categorías para este mes
                $agrupados[$region][$servicio][$medico]['meses'][$mes] = [];
                foreach ($categorias as $catKey => $catData) {
                    $agrupados[$region][$servicio][$medico]['meses'][$mes][$catKey] = [
                        'total' => 0,
                        'detalles' => []
                    ];
                }
                $agrupados[$region][$servicio][$medico]['meses'][$mes]['otros'] = [
                    'total' => 0,
                    'detalles' => []
                ];
            }
            
            // Agregar a la categoría correspondiente
            if (isset($agrupados[$region][$servicio][$medico]['meses'][$mes][$categoria])) {
                $agrupados[$region][$servicio][$medico]['meses'][$mes][$categoria]['total'] += $cantidad;
                $agrupados[$region][$servicio][$medico]['meses'][$mes][$categoria]['detalles'][] = [
                    'codigo' => $codigo,
                    'cantidad' => $cantidad,
                    'id_prestaciones' => $prestacion->id_prestaciones
                ];
            }
        }
        
        return $agrupados;
    }

    private function calcularPromedioMensual($anio)
    {
        $mesesConRegistros = Prestacion::where('anio', $anio)
            ->distinct('mes')
            ->count('mes');
        
        $totalRegistros = Prestacion::where('anio', $anio)->count();
        
        if ($mesesConRegistros > 0) {
            return round($totalRegistros / $mesesConRegistros, 1);
        }
        
        return 0;
    }

    /**
     * Mostrar detalles de un médico específico
     */
    public function detalles($region, $servicio, $medicoId, $anio)
{
    $medico = Medico::findOrFail($medicoId);
    
    // DECODIFICAR el servicio de la URL
    $servicioDecodificado = urldecode($servicio);
    $servicioModel = Servicio::where('nombre', $servicioDecodificado)->first();
    
    // Si no encuentra el servicio, buscar sin filtro de servicio
    if (!$servicioModel) {
        $prestaciones = Prestacion::with(['servicio', 'medico'])
            ->where('region', $region)
            ->where('id_medico', $medicoId)
            ->where('anio', $anio)
            ->orderBy('mes')
            ->orderBy('codigo')
            ->get();
    } else {
        $prestaciones = Prestacion::with(['servicio', 'medico'])
            ->where('region', $region)
            ->where('servicio_id', $servicioModel->id_servicios)
            ->where('id_medico', $medicoId)
            ->where('anio', $anio)
            ->orderBy('mes')
            ->orderBy('codigo')
            ->get();
    }
    
    $categorias = $this->obtenerCategorias();
    
    return view('prestaciones.detalles', compact(
        'prestaciones', 
        'medico', 
        'servicio', 
        'region', 
        'anio',
        'categorias'
    ));
}

public function create()
{
    $regiones = Region::orderBy('id_regiones')->get();
    
    // Cargar servicios con sus médicos
    $servicios = Servicio::with('medicos')->orderBy('nombre')->get();
    
    // Cargar todos los médicos
    $medicos = Medico::orderBy('nombre')->get();
    
    return view('prestaciones.create', compact('regiones', 'servicios', 'medicos'));
}

    public function store(Request $request)
    {
        // Validación para múltiples prestaciones
        $request->validate([
            'region' => 'required|integer|between:1,20',
            'servicio_id' => 'required|exists:servicios,id_servicios',
            'id_medico' => 'required|exists:medicos,id_medico',
            'prestaciones' => 'required|array|min:1',
            'prestaciones.*.mes' => 'required|string|in:Enero,Febrero,Marzo,Abril,Mayo,Junio,Julio,Agosto,Septiembre,Octubre,Noviembre,Diciembre',
            'prestaciones.*.anio' => 'required|integer|between:2023,2025',
            'prestaciones.*.codigo' => 'required|numeric',
            'prestaciones.*.cantidad' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();

        try {
            $prestacionesCreadas = [];
            
            foreach ($request->prestaciones as $prestacionData) {
                $prestacion = Prestacion::create([
                    'region' => $request->region,
                    'servicio_id' => $request->servicio_id,
                    'id_medico' => $request->id_medico,
                    'mes' => $prestacionData['mes'],
                    'anio' => $prestacionData['anio'],
                    'codigo' => $prestacionData['codigo'],
                    'cantidad' => $prestacionData['cantidad']
                ]);
                
                $prestacionesCreadas[] = $prestacion;
            }

            DB::commit();

            return redirect()->route('prestaciones.index')
                ->with('success', 'Se han registrado ' . count($prestacionesCreadas) . ' prestaciones exitosamente.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al registrar las prestaciones: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($id)
    {
        $prestacion = Prestacion::with(['servicio', 'medico'])->findOrFail($id);
        return view('prestaciones.show', compact('prestacion'));
    }

    public function edit($id)
    {
        $prestacion = Prestacion::findOrFail($id);
        $servicios = Servicio::all();
        $medicos = Medico::all();
        
        return view('prestaciones.edit', compact('prestacion', 'servicios', 'medicos'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'region' => 'required|integer',
            'servicio_id' => 'required|exists:servicios,id_servicios',
            'id_medico' => 'required|exists:medicos,id_medico',
            'mes' => 'required|string',
            'codigo' => 'required|numeric',
            'cantidad' => 'required|integer|min:1',
            'anio' => 'required|integer'
        ]);

        $prestacion = Prestacion::findOrFail($id);
        $prestacion->update($request->all());

        return redirect()->route('prestaciones.index')
                         ->with('success', 'Prestación actualizada exitosamente.');
    }

    public function destroy($id)
    {
        $prestacion = Prestacion::findOrFail($id);
        $prestacion->delete();

        return redirect()->route('prestaciones.index')
                         ->with('success', 'Prestación eliminada exitosamente.');
    }
    public function getServiciosByRegion($regionId)
{
    $servicios = Servicio::where('id_regiones', $regionId)
        ->orderBy('nombre')
        ->get();
    
    return response()->json($servicios);
}

public function getMedicosByServicio($servicioId)
{
    $servicio = Servicio::with('medicos')->find($servicioId);
    
    return response()->json($servicio->medicos ?? []);
}
public function export(Request $request)
{
    $anio = $request->input('anio', date('Y'));
    $region = $request->input('region');
    $mes = $request->input('mes');
    $servicio = $request->input('servicio');
    
    $filename = 'prestaciones';
    
    if ($anio) $filename .= '_' . $anio;
    if ($region) $filename .= '_region_' . $region;
    if ($mes) $filename .= '_' . strtolower($mes);
    
    $filename .= '_' . date('Y-m-d_H-i') . '.xlsx';
    
    return Excel::download(new PrestacionesExport($anio, $region, $mes, $servicio), $filename);
}
}