<?php

namespace App\Http\Controllers;

use App\Http\Controllers\PrestacionController;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function exportExcel(Request $request)
    {
        $anio = $request->input('anio', date('Y'));
        $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        $categorias = app(PrestacionController::class)->obtenerCategorias();

        $datosAgrupados = app(PrestacionController::class)->obtenerDatosAgrupados($anio, $request);

        $filename = 'prestaciones_' . $anio . '_' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($datosAgrupados, $meses, $categorias) {
            $file = fopen('php://output', 'w');

            $headerRow1 = ['Región', 'Servicio', 'Médico/Profesional'];
            $headerRow2 = ['', '', ''];
            $headerRow3 = ['', '', ''];

            foreach ($meses as $mes) {
                foreach ($categorias as $categoria) {
                    $headerRow1[] = $mes;
                    $headerRow2[] = $categoria['nombre'];
                    $headerRow3[] = 'Total';
                }
            }

            $headerRow1[] = 'Total';
            $headerRow2[] = '';
            $headerRow3[] = '';

            fputcsv($file, $headerRow1);
            fputcsv($file, $headerRow2);
            fputcsv($file, $headerRow3);

            $totalGeneral = 0;
            $totalesPorRegion = [];
            $totalesPorMesCategoriaRegion = [];

            foreach ($datosAgrupados as $region => $servicios) {
                $regionTotal = 0;

                foreach ($servicios as $servicioNombre => $medicos) {
                    $servicioTotal = 0;

                    foreach ($medicos as $medicoNombre => $datosMedico) {
                        $row = ['', '', $medicoNombre];

                        foreach ($meses as $mes) {
                            foreach ($categorias as $catKey => $categoria) {
                                $cantidad = $datosMedico['meses'][$mes][$catKey]['total'] ?? 0;
                                $row[] = $cantidad;
                                $servicioTotal += $cantidad;
                                $regionTotal += $cantidad;
                                $totalGeneral += $cantidad;

                                if (!isset($totalesPorMesCategoriaRegion[$region][$mes])) {
                                    $totalesPorMesCategoriaRegion[$region][$mes] = [];
                                }
                                if (!isset($totalesPorMesCategoriaRegion[$region][$mes][$catKey])) {
                                    $totalesPorMesCategoriaRegion[$region][$mes][$catKey] = 0;
                                }
                                $totalesPorMesCategoriaRegion[$region][$mes][$catKey] += $cantidad;
                            }
                        }

                        $row[] = $servicioTotal;
                        fputcsv($file, $row);
                    }
                }

                $totalesPorRegion[$region] = $regionTotal;

                $totalRegionRow = ['TOTAL REGIÓN ' . $region, '', count($servicios) . ' servicios'];
                foreach ($meses as $mes) {
                    foreach ($categorias as $catKey => $categoria) {
                        $totalRegionRow[] = $totalesPorMesCategoriaRegion[$region][$mes][$catKey] ?? 0;
                    }
                }
                $totalRegionRow[] = $regionTotal;
                fputcsv($file, $totalRegionRow);

                fputcsv($file, []);
            }

            $totalGeneralRow = ['TOTAL GENERAL TODAS LAS REGIONES', '', ''];
            foreach ($meses as $mes) {
                foreach ($categorias as $catKey => $categoria) {
                    $suma = 0;
                    foreach ($datosAgrupados as $region => $servicios) {
                        $suma += $totalesPorMesCategoriaRegion[$region][$mes][$catKey] ?? 0;
                    }
                    $totalGeneralRow[] = $suma;
                }
            }
            $totalGeneralRow[] = $totalGeneral;
            fputcsv($file, $totalGeneralRow);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportReporteConsolidado(Request $request)
    {
        return $this->exportExcel($request);
    }
}