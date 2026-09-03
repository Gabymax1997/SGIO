<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockCabecera extends Model
{
    protected $table = 'stock_cabecera';

    protected $primaryKey = 'id_stock_cabecera';

    public $timestamps = false;

    protected $fillable = ['id_stock_cabecera', 'stock_id'];
}
