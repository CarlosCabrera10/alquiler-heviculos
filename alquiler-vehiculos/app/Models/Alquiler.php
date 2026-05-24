<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alquiler extends Model
{
    protected $table = 'alquileres';

    protected $fillable = [
        'cliente_id', 'vehiculo_id', 'fecha_inicio',
        'fecha_fin', 'total', 'estado', 'observaciones',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class);
    }

    public function pago()
    {
        return $this->hasOne(Pago::class);
    }
}
