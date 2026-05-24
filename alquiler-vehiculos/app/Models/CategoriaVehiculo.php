<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriaVehiculo extends Model
{
    protected $table    = 'categorias_vehiculo';
    protected $fillable = ['nombre', 'descripcion'];

    public function vehiculos()
    {
        return $this->hasMany(Vehiculo::class, 'categoria_id');
    }
}
