<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnvioCabecera extends Model
{
    protected $table = 'envios_cabecera';

    protected $primaryKey = 'id_envio';

    public $timestamps = false;

    protected $casts = [
        'nro_comprobante' => 'string',
    ];

    protected $fillable = [
        'nro_comprobante',
        'fecha_envio',
        'id_servicio',
        'recibido',
        'observaciones',
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'id_servicio', 'id_servicios');
    }

    public function detalles()
    {
        return $this->hasMany(EnvioDetalle::class, 'envio_id', 'id_envio');
    }

    public function insumos()
    {
        return $this->hasMany(Envio::class, 'envio_id', 'id_envio');
    }
}
