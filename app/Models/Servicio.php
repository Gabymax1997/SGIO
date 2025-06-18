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
