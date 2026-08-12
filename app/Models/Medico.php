<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    protected $table = 'medicos';
    protected $primaryKey = 'id_medico';
    public $timestamps = false;
    
    protected $fillable = [
        'nombre',
        'apellido',
        'dni',
        'id_regiones',
        'situacion_revista',
        'estado',
        'observaciones',
    ];
    
    // Relación con servicios
    public function servicios()
{
    return $this->belongsToMany(
        Servicio::class,
        'medico_servicio',
        'id_medico',
        'id_servicios'
    );
}

    
    // Relación con región
    public function region()
    {
        return $this->belongsTo(Region::class, 'id_regiones', 'id_regiones');
    }
}
