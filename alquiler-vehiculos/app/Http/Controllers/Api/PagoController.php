<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index()
    {
        return response()->json(Pago::with('alquiler.cliente.usuario')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'alquiler_id'  => 'required|exists:alquileres,id',
            'monto'        => 'required|numeric|min:0',
            'metodo_pago'  => 'required|in:efectivo,tarjeta,transferencia',
            'estado'       => 'in:pagado,pendiente',
        ]);

        $pago = Pago::create(array_merge($data, [
            'fecha_pago' => now(),
            'estado'     => $data['estado'] ?? 'pagado',
        ]));

        return response()->json($pago->load('alquiler'), 201);
    }

    public function show(Pago $pago)
    {
        return response()->json($pago->load('alquiler.cliente.usuario'));
    }

    public function update(Request $request, Pago $pago)
    {
        $data = $request->validate([
            'monto'       => 'numeric|min:0',
            'metodo_pago' => 'in:efectivo,tarjeta,transferencia',
            'estado'      => 'in:pagado,pendiente',
        ]);

        $pago->update($data);
        return response()->json($pago->load('alquiler'));
    }

    public function destroy(Pago $pago)
    {
        $pago->delete();
        return response()->json(null, 204);
    }
}
