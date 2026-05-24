<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CategoriaVehiculo;
use Illuminate\Http\Request;

class CategoriaVehiculoController extends Controller
{
    public function index()
    {
        return response()->json(CategoriaVehiculo::withCount('vehiculos')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'      => 'required|string|max:100',
            'descripcion' => 'nullable|string',
        ]);

        return response()->json(CategoriaVehiculo::create($data), 201);
    }

    public function show(CategoriaVehiculo $categoriaVehiculo)
    {
        return response()->json($categoriaVehiculo->load('vehiculos'));
    }

    public function update(Request $request, CategoriaVehiculo $categoriaVehiculo)
    {
        $data = $request->validate([
            'nombre'      => 'string|max:100',
            'descripcion' => 'nullable|string',
        ]);

        $categoriaVehiculo->update($data);
        return response()->json($categoriaVehiculo);
    }

    public function destroy(CategoriaVehiculo $categoriaVehiculo)
    {
        $categoriaVehiculo->delete();
        return response()->json(null, 204);
    }
}
