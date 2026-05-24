<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        return response()->json(Cliente::with('usuario')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'usuario_id'         => 'required|exists:users,id',
            'dui'                => 'required|string|max:10|unique:clientes',
            'licencia_conducir'  => 'required|string|max:20|unique:clientes',
            'telefono'           => 'nullable|string|max:15',
            'direccion'          => 'nullable|string',
            'fecha_nacimiento'   => 'nullable|date',
        ]);

        $cliente = Cliente::create($data);
        return response()->json($cliente->load('usuario'), 201);
    }

    public function show(Cliente $cliente)
    {
        return response()->json($cliente->load(['usuario', 'alquileres']));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $data = $request->validate([
            'dui'               => 'string|max:10|unique:clientes,dui,' . $cliente->id,
            'licencia_conducir' => 'string|max:20|unique:clientes,licencia_conducir,' . $cliente->id,
            'telefono'          => 'nullable|string|max:15',
            'direccion'         => 'nullable|string',
            'fecha_nacimiento'  => 'nullable|date',
        ]);

        $cliente->update($data);
        return response()->json($cliente->load('usuario'));
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return response()->json(null, 204);
    }
}
