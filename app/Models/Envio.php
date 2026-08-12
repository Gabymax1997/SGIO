<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Envio extends Model
{
    protected $table = 'envios';

    protected $fillable = ['producto', 'detalle', 'cantidad', 'id_servicios', 'recibido', 'fecha_envio', 'fecha_pedido'];

    protected $casts = [
        'fecha_envio' => 'date',
        'fecha_pedido' => 'date',
    ];

    public $timestamps = false;

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'id_servicios', 'id_servicios');
    }
    public function detalles()
{
    return $this->hasMany(EnvioDetalle::class, 'envio_id');
}
public function cabecera()
{
    return $this->belongsTo(EnvioCabecera::class, 'envio_id');
}
}
