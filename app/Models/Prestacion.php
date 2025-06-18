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
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'servicio_id', 'id_servicios');
    }
}
