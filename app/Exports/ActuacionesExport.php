<?php

namespace App\Exports;

use App\Models\Prestacion;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PrestacionesExport implements FromCollection, WithHeadings
{
    protected $anio;
    protected $region;
    protected $mes;
    protected $servicio;

    public function __construct($anio = null, $region = null, $mes = null, $servicio = null)
    {
        $this->anio = $anio;
        $this->region = $region;
        $this->mes = $mes;
        $this->servicio = $servicio;
    }

    public function collection()
    {
        $query = Prestacion::with(['servicio', 'medico'])
            ->orderBy('region')
            ->orderBy('servicio_id')
            ->orderBy('id_medico')
            ->orderBy('mes')
            ->orderBy('codigo');

        if ($this->anio) {
            $query->where('anio', $this->anio);
        }

        if ($this->region) {
            $query->where('region', $this->region);
        }

        if ($this->mes) {
            $query->where('mes', $this->mes);
        }

        if ($this->servicio) {
            $query->whereHas('servicio', function($q) {
                $q->where('nombre', 'like', '%' . $this->servicio . '%');
            });
        }

        // Formatear los datos manualmente
        return $query->get()->map(function($prestacion) {
            return [
                'ID' => $prestacion->id_prestaciones,
                'Región' => 'Región ' . $prestacion->region,
                'Servicio' => $prestacion->servicio->nombre ?? 'No especificado',
                'Médico' => $prestacion->medico->nombre . ' ' . $prestacion->medico->apellido,
                'DNI' => $prestacion->medico->dni,
                'Mes' => $prestacion->mes,
                'Año' => $prestacion->anio,
                'Código' => $prestacion->codigo,
                'Cantidad' => $prestacion->cantidad,
                'Fecha Registro' => $prestacion->created_at ? $prestacion->created_at->format('d/m/Y H:i') : ''
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Región',
            'Servicio',
            'Médico',
            'DNI',
            'Mes',
            'Año',
            'Código',
            'Cantidad',
            'Fecha Registro'
        ];
    }
}