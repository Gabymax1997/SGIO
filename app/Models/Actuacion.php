<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actuacion extends Model
{
    use HasFactory;

  protected $table = 'actuaciones';

    protected $fillable = [
        'region',
        'servicio', 
        'medico_profesional',
        'novedad',
        'mes',
        'cons',
        'pres',
        'anio'
    ];

    // Accesor para el total (calculado automáticamente)
    public function getTotalAttribute()
    {
        return $this->cons + $this->pres;
    }

    // Scope para filtrar por región
    public function scopePorRegion($query, $region)
    {
        return $query->where('region', $region);
    }

    // Scope para filtrar por mes
    public function scopePorMes($query, $mes)
    {
        return $query->where('mes', $mes);
    }

    // Scope para filtrar por año
    public function scopePorAnio($query, $anio)
    {
        return $query->where('anio', $anio);
    }
}