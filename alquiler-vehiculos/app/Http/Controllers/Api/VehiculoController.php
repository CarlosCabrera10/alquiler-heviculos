<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehiculo;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehiculo::with('categoria');

        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->has('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'categoria_id' => 'required|exists:categorias_vehiculo,id',
            'marca'        => 'required|string|max:100',
            'modelo'       => 'required|string|max:100',
            'anio'         => 'required|integer|min:1990|max:2030',
            'placa'        => 'required|string|max:10|unique:vehiculos',
            'color'        => 'required|string|max:50',
            'precio_dia'   => 'required|numeric|min:0',
            'estado'       => 'in:disponible,alquilado,mantenimiento',
            'imagen'       => 'nullable|string',
            'imagenes'     => 'nullable|array',
            'imagenes.*'   => 'url',
        ]);

        if (!empty($data['imagenes']) && empty($data['imagen'])) {
            $data['imagen'] = $data['imagenes'][0];
        }

        return response()->json(Vehiculo::create($data)->load('categoria'), 201);
    }

    public function show(Vehiculo $vehiculo)
    {
        return response()->json($vehiculo->load(['categoria', 'mantenimientos']));
    }

    public function update(Request $request, Vehiculo $vehiculo)
    {
        $data = $request->validate([
            'categoria_id' => 'exists:categorias_vehiculo,id',
            'marca'        => 'string|max:100',
            'modelo'       => 'string|max:100',
            'anio'         => 'integer|min:1990|max:2030',
            'placa'        => 'string|max:10|unique:vehiculos,placa,' . $vehiculo->id,
            'color'        => 'string|max:50',
            'precio_dia'   => 'numeric|min:0',
            'estado'       => 'in:disponible,alquilado,mantenimiento',
            'imagen'       => 'nullable|string',
            'imagenes'     => 'nullable|array',
            'imagenes.*'   => 'url',
        ]);

        if (!empty($data['imagenes']) && empty($data['imagen'])) {
            $data['imagen'] = $data['imagenes'][0];
        }

        $vehiculo->update($data);
        return response()->json($vehiculo->load('categoria'));
    }

    public function destroy(Vehiculo $vehiculo)
    {
        $vehiculo->delete();
        return response()->json(null, 204);
    }
}
