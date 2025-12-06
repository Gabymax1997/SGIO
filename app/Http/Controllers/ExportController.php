<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function exportExcel(Request $request)
    {
        // Datos de prueba
        $data = "ID,Región,Servicio,Médico,DNI,Mes,Año,Código,Cantidad\n";
        $data .= "1,Región 1,Hospital Central,Dr. Juan Pérez,12345678,Enero,2024,1.1,10\n";
        $data .= "2,Región 2,Clínica Sur,Dra. María López,87654321,Febrero,2024,2.1,5\n";
        
        $filename = 'prestaciones_prueba_' . date('Y-m-d') . '.csv';
        
        return response($data)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
    
    public function exportReporteConsolidado(Request $request)
    {
        // Por ahora, usa el mismo método
        return $this->exportExcel($request);
    }
}