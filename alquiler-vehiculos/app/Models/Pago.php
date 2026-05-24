<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $fillable = [
        'alquiler_id', 'monto', 'metodo_pago', 'fecha_pago', 'estado',
    ];

    public function alquiler()
    {
        return $this->belongsTo(Alquiler::class);
    }
}
