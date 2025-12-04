<?php

namespace App\Http\Controllers;

use App\Models\Actuacion;
use Illuminate\Http\Request;
use App\Exports\ActuacionesExport;
use Maatwebsite\Excel\Facades\Excel;

class ActuacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Actuacion::query();
        
        // Filtros
        if ($request->filled('region')) {
            $query->where('region', $request->region);
        }
        
        if ($request->filled('mes')) {
            $query->where('mes', $request->mes);
        }
        
        // Año por defecto: año actual
        $anioFiltro = $request->filled('anio') ? $request->anio : date('Y');
        $query->where('anio', $anioFiltro);
        
        // ORDENAR POR REGIÓN y luego por fecha de creación
        $actuaciones = $query->orderBy('region')
                            ->orderBy('created_at', 'desc')
                            ->paginate(20);
        
        // CORRECCIÓN: Totales SOLO del año filtrado
        $totalesQuery = Actuacion::where('anio', $anioFiltro);
        
        if ($request->filled('region')) {
            $totalesQuery->where('region', $request->region);
        }
        
        if ($request->filled('mes')) {
            $totalesQuery->where('mes', $request->mes);
        }
        
        $totales = $totalesQuery->selectRaw('SUM(cons) as total_cons, SUM(pres) as total_pres, SUM(cons + pres) as total_general')->first();
        
        return view('actuaciones.index', compact('actuaciones', 'totales', 'anioFiltro'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $regiones = range(1, 20);
        $meses = [
            'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
        ];
        
        $servicios = [
            'HOSPITAL DU GRATY',
            'HOSPITAL REGIONAL',
            'CENTRO DE SALUD NORTE',
            'CENTRO DE SALUD SUR',
            'CLINICA ODONTOLOGICA CENTRAL'
        ];
        
        return view('actuaciones.create', compact('regiones', 'meses', 'servicios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'region' => 'required|integer',
            'servicio' => 'required|string|max:255',
            'medico_profesional' => 'required|string|max:255',
            'mes' => 'required|string',
            'cons' => 'required|integer|min:0',
            'pres' => 'required|integer|min:0',
            'anio' => 'required|integer'
        ]);

        Actuacion::create($request->all());

        return redirect()->route('actuaciones.index')
                         ->with('success', 'Actuación registrada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $actuacion = Actuacion::findOrFail($id);
        return view('actuaciones.show', compact('actuacion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $actuacion = Actuacion::findOrFail($id);
        
        $regiones = range(1, 20);
        $meses = [
            'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
        ];
        
        $servicios = [
            'HOSPITAL DU GRATY',
            'HOSPITAL REGIONAL',
            'CENTRO DE SALUD NORTE',
            'CENTRO DE SALUD SUR',
            'CLINICA ODONTOLOGICA CENTRAL'
        ];
        
        return view('actuaciones.edit', compact('actuacion', 'regiones', 'meses', 'servicios'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'region' => 'required|integer',
            'servicio' => 'required|string|max:255',
            'medico_profesional' => 'required|string|max:255',
            'mes' => 'required|string',
            'cons' => 'required|integer|min:0',
            'pres' => 'required|integer|min:0',
            'anio' => 'required|integer'
        ]);

        $actuacion = Actuacion::findOrFail($id);
        $actuacion->update($request->all());

        return redirect()->route('actuaciones.index')
                         ->with('success', 'Actuación actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $actuacion = Actuacion::findOrFail($id);
        $actuacion->delete();

        return redirect()->route('actuaciones.index')
                         ->with('success', 'Actuación eliminada exitosamente.');
    }
    public function exportExcel(Request $request)
{
    $region = $request->region;
    $mes = $request->mes;
    $anio = $request->anio ?? date('Y');
    
    $query = Actuacion::query();
    
    if ($region) {
        $query->where('region', $region);
    }
    
    if ($mes) {
        $query->where('mes', $mes);
    }
    
    $query->where('anio', $anio);
    
    $actuaciones = $query->orderBy('region')->orderBy('mes')->get();
    
    $filename = 'actuaciones_' . $anio;
    if ($region) $filename .= '_region_' . $region;
    if ($mes) $filename .= '_' . strtolower($mes);
    $filename .= '.csv';
    
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="' . $filename . '"',
    ];
    
    $callback = function() use ($actuaciones) {
        $file = fopen('php://output', 'w');
        
        // Encabezados
        fputcsv($file, [
            'REGION', 'SERVICIO', 'PROFESIONAL', 'NOVEDAD', 
            'MES', 'AÑO', 'CONSULTAS', 'PRESTACIONES', 'TOTAL'
        ]);
        
        // Datos
        foreach ($actuaciones as $actuacion) {
            fputcsv($file, [
                'Región ' . $actuacion->region,
                $actuacion->servicio,
                $actuacion->medico_profesional,
                $actuacion->novedad ?? '',
                $actuacion->mes,
                $actuacion->anio,
                $actuacion->cons,
                $actuacion->pres,
                $actuacion->cons + $actuacion->pres
            ]);
        }
        
        fclose($file);
    };
    
    return response()->stream($callback, 200, $headers);
}
}