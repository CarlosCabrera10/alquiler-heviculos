<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alquiler;
use App\Models\Vehiculo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AlquilerController extends Controller
{
    public function index()
    {
        return response()->json(
            Alquiler::with(['cliente.usuario', 'vehiculo', 'pago'])->get()
        );
    }

    public function misAlquileres(Request $request)
    {
        $clienteId = $request->query('cliente_id');
        if (!$clienteId) {
            return response()->json([]);
        }
        return response()->json(
            Alquiler::with(['vehiculo.categoria', 'pago'])
                ->where('cliente_id', $clienteId)
                ->orderByDesc('created_at')
                ->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cliente_id'    => 'required|exists:clientes,id',
            'vehiculo_id'   => 'required|exists:vehiculos,id',
            'fecha_inicio'  => 'required|date|after_or_equal:today',
            'fecha_fin'     => 'required|date|after:fecha_inicio',
            'observaciones' => 'nullable|string',
        ]);

        $vehiculo = Vehiculo::findOrFail($data['vehiculo_id']);

        if ($vehiculo->estado !== 'disponible') {
            return response()->json(['message' => 'El vehículo no está disponible.'], 422);
        }

        $dias  = Carbon::parse($data['fecha_inicio'])->diffInDays(Carbon::parse($data['fecha_fin']));
        $total = $dias * $vehiculo->precio_dia;

        $alquiler = Alquiler::create(array_merge($data, ['total' => $total, 'estado' => 'pendiente']));

        return response()->json($alquiler->load(['cliente.usuario', 'vehiculo']), 201);
    }

    public function show(Alquiler $alquiler)
    {
        return response()->json($alquiler->load(['cliente.usuario', 'vehiculo', 'pago']));
    }

    public function update(Request $request, Alquiler $alquiler)
    {
        $data = $request->validate([
            'fecha_fin'     => 'sometimes|date',
            'estado'        => 'sometimes|in:activo,finalizado,cancelado',
            'observaciones' => 'nullable|string',
        ]);

        Log::debug('Alquiler update', ['id' => $alquiler->id, 'data' => $data, 'request' => $request->all()]);

        if (!empty($data)) {
            DB::table('alquileres')->where('id', $alquiler->id)->update($data);
        }

        if (isset($data['estado'])) {
            if ($data['estado'] === 'activo') {
                DB::table('vehiculos')->where('id', $alquiler->vehiculo_id)->update(['estado' => 'alquilado']);
            } elseif (in_array($data['estado'], ['finalizado', 'cancelado'])) {
                DB::table('vehiculos')->where('id', $alquiler->vehiculo_id)->update(['estado' => 'disponible']);
            }
        }

        return response()->json(Alquiler::with(['cliente.usuario', 'vehiculo', 'pago'])->find($alquiler->id));
    }

    public function destroy(Alquiler $alquiler)
    {
        $alquiler->vehiculo->update(['estado' => 'disponible']);
        $alquiler->delete();
        return response()->json(null, 204);
    }
}
