<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockServicio extends Model
{
    // Nombre de la tabla en la base de datos (por si no sigue la convención)
    protected $table = 'stock_servicio';

    // Clave primaria personalizada
    protected $primaryKey = 'id_stock_servicio';

    // Laravel no tiene timestamps en esta tabla
    public $timestamps = false;

    // Atributos que se pueden asignar masivamente
    protected $fillable = [
        'id_servicios',
        'id_producto',
        'stock',
    ];

    // Relaciones (opcional pero útil si querés acceder al servicio o producto directamente)
    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'id_servicios');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }
}
