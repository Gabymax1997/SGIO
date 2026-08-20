<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Servicio extends Model
{
    protected $table = 'servicios';
    protected $primaryKey = 'id_servicios';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'director',
        'localidad',
        'id_regiones'
    ];

    // Relación con la región
    public function region()
    {
        return $this->belongsTo(Region::class, 'id_regiones', 'id_regiones');
    }

    // Relación con médicos - PARA TABLA SIN ID AUTOINCREMENTAL
   public function medicos()
{
    return $this->belongsToMany(
        Medico::class,
        'medico_servicio',
        'id_servicios',
        'id_medico'
    );
}


    // Relación con prestaciones
    public function prestaciones()
    {
        return $this->hasMany(Prestacion::class, 'servicio_id', 'id_servicios');
    }

    // Relación con envíos
    public function envios()
    {
        return $this->hasMany(Envio::class, 'destino', 'id_servicios');
    }

    // Cálculo de stock por servicio
    public function stock()
    {
        return DB::table('envios')
            ->select('producto', DB::raw('SUM(cantidad) as total'))
            ->where('destino', $this->id_servicios)
            ->groupBy('producto')
            ->get();
    }
}