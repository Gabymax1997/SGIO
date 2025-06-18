<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsumoPrestacion extends Model
{
    protected $table = 'consumos_prestaciones';
    protected $primaryKey = 'id_consumos_prestaciones';
    public $timestamps = false;

    protected $fillable = [
        'codigo_prestacion',
        'producto_id',
        'cantidad',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id', 'id_producto');
    }
}
