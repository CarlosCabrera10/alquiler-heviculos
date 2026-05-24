<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'usuario_id', 'dui', 'licencia_conducir',
        'telefono', 'direccion', 'fecha_nacimiento',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function alquileres()
    {
        return $this->hasMany(Alquiler::class);
    }
}
