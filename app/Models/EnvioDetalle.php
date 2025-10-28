<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnvioDetalle extends Model
{
    protected $table = 'envio_detalles';

    protected $fillable = [
        'envio_id',
        'id_producto',
        'detalle',
        'cantidad'
    ];

    public function envio()
    {
        return $this->belongsTo(Envio::class, 'envio_id');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }
}
