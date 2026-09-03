<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{

     protected $table = 'stocks'; // Nombre exacto de la tabla
    
     public $timestamps = false; 

    protected $primaryKey = 'stock_id';
     
    protected $fillable = ['producto', 'especialidad', 'detalle', 'cantidad', 'fecha_vencimiento', 'nombre', 'cuit', 'fecha', 'observaciones', 'id_stock_cabecera'];


}
