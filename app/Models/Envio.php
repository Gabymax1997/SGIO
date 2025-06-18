<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Envio extends Model
{
    protected $table = 'envios';

    protected $fillable = ['producto', 'detalle', 'cantidad', 'id_servicios', 'recibido', 'fecha_envio'];

    public $timestamps = false;

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'id_servicios', 'id_servicios');
    }
}
