<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    protected $fillable = [
        'categoria_id', 'marca', 'modelo', 'anio',
        'placa', 'color', 'precio_dia', 'estado', 'imagen', 'imagenes',
    ];

    protected $casts = [
        'imagenes' => 'array',
    ];

    public function categoria()
    {
        return $this->belongsTo(CategoriaVehiculo::class, 'categoria_id');
    }

    public function alquileres()
    {
        return $this->hasMany(Alquiler::class);
    }

    public function mantenimientos()
    {
        return $this->hasMany(Mantenimiento::class);
    }
}
