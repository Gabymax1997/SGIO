<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestacion extends Model
{
    protected $table = 'prestaciones';
    protected $primaryKey = 'id_prestaciones';
    public $timestamps = false;

    protected $fillable = [
        'servicio_id',
        'mes',
        'codigo',
        'cantidad',
        'anio',
        'region',
        'id_medico',
        
    ];
public function medico()
{
    return $this->belongsTo(Medico::class, 'id_medico', 'id_medico');
}
    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'servicio_id', 'id_servicios');
    }
}
