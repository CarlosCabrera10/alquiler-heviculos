<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mantenimiento;
use App\Models\Vehiculo;
use Illuminate\Http\Request;

class MantenimientoController extends Controller
{
    public function index()
    {
        return response()->json(Mantenimiento::with('vehiculo')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vehiculo_id'         => 'required|exists:vehiculos,id',
            'fecha'               => 'required|date',
            'descripcion'         => 'required|string',
            'costo'               => 'nullable|numeric|min:0',
            'tecnico_responsable' => 'nullable|string|max:100',
        ]);

        $mantenimiento = Mantenimiento::create($data);

        Vehiculo::findOrFail($data['vehiculo_id'])->update(['estado' => 'mantenimiento']);

        return response()->json($mantenimiento->load('vehiculo'), 201);
    }

    public function show(Mantenimiento $mantenimiento)
    {
        return response()->json($mantenimiento->load('vehiculo'));
    }

    public function update(Request $request, Mantenimiento $mantenimiento)
    {
        $data = $request->validate([
            'fecha'               => 'date',
            'descripcion'         => 'string',
            'costo'               => 'nullable|numeric|min:0',
            'tecnico_responsable' => 'nullable|string|max:100',
        ]);

        $mantenimiento->update($data);
        return response()->json($mantenimiento->load('vehiculo'));
    }

    public function destroy(Mantenimiento $mantenimiento)
    {
        $mantenimiento->delete();
        return response()->json(null, 204);
    }
}
