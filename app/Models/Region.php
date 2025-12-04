<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    protected $table = 'regiones';
    protected $primaryKey = 'id_regiones';
    public $timestamps = false;
    
    protected $fillable = [
        'nombre',
        'numero' 
    ];
    
    // Relación inversa con servicios
    public function servicios()
    {
        return $this->hasMany(Servicio::class, 'id_regiones', 'id_regiones');
    }
}