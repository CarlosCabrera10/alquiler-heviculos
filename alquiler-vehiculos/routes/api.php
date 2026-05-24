<?php

use App\Http\Controllers\Api\AlquilerController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoriaVehiculoController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\MantenimientoController;
use App\Http\Controllers\Api\PagoController;
use App\Http\Controllers\Api\VehiculoController;
use Illuminate\Support\Facades\Route;

// ── Rutas públicas ─────────────────────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);  // Auto-registro de clientes
Route::post('/login',    [AuthController::class, 'login']);

// Crear admin/empleado (público por ahora)
Route::post('/register-admin', [AuthController::class, 'registerAdmin']);

// Catálogo público de vehículos y categorías (solo lectura)
Route::get('/vehiculos',               [VehiculoController::class, 'index']);
Route::get('/vehiculos/{vehiculo}',    [VehiculoController::class, 'show']);
Route::get('/categorias-vehiculo',     [CategoriaVehiculoController::class, 'index']);

// ── Rutas (sin autenticación por ahora) ───────────────────────────────────
Route::post('/logout',        [AuthController::class, 'logout']);
Route::get('/mis-alquileres', [AlquilerController::class, 'misAlquileres']);

Route::apiResource('clientes',            ClienteController::class);
Route::apiResource('categorias-vehiculo', CategoriaVehiculoController::class)->except(['index']);
Route::apiResource('vehiculos',           VehiculoController::class)->except(['index', 'show']);
Route::apiResource('alquileres', AlquilerController::class)->parameters(['alquileres' => 'alquiler']);
Route::apiResource('pagos',               PagoController::class);
Route::apiResource('mantenimientos',      MantenimientoController::class);
