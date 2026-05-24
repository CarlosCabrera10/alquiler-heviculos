<?php

namespace Database\Seeders;

use App\Models\CategoriaVehiculo;
use App\Models\User;
use App\Models\Vehiculo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Categorías ──────────────────────────────────────────────────────
        $deportivo = CategoriaVehiculo::firstOrCreate(['nombre' => 'Deportivo'],  ['descripcion' => 'Vehículos de alto rendimiento y potencia']);
        $sedan     = CategoriaVehiculo::firstOrCreate(['nombre' => 'Sedan'],      ['descripcion' => 'Sedanes cómodos para ciudad y carretera']);
        $suv       = CategoriaVehiculo::firstOrCreate(['nombre' => 'SUV'],        ['descripcion' => 'Vehículos utilitarios deportivos']);
        $pickup    = CategoriaVehiculo::firstOrCreate(['nombre' => 'Pickup'],     ['descripcion' => 'Camionetas de carga y uso mixto']);

        // ── Usuario admin ────────────────────────────────────────────────────
        User::firstOrCreate(['email' => 'admin@autoalquiler.com'], [
            'name'     => 'Administrador',
            'password' => Hash::make('Admin123!'),
            'rol'      => 'admin',
        ]);

        // ── Ford Mustang GT ──────────────────────────────────────────────────
        Vehiculo::firstOrCreate(['placa' => 'P-001-MG'], [
            'categoria_id' => $deportivo->id,
            'marca'        => 'Ford',
            'modelo'       => 'Mustang GT',
            'anio'         => 2023,
            'color'        => 'Rojo Vivo',
            'precio_dia'   => 120.00,
            'estado'       => 'disponible',
            'imagen'       => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=1920&q=90',
            'imagenes'     => [
                'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=1920&q=90',
                'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=1920&q=90',
                'https://images.unsplash.com/photo-1541443131876-44b03de101c5?w=1920&q=90',
                'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=1920&q=90',
                'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=1920&q=90',
            ],
        ]);

        // ── Mitsubishi Lancer Evolution X ───────────────────────────────────
        Vehiculo::firstOrCreate(['placa' => 'P-002-EV'], [
            'categoria_id' => $deportivo->id,
            'marca'        => 'Mitsubishi',
            'modelo'       => 'Lancer Evolution X',
            'anio'         => 2015,
            'color'        => 'Blanco Perla',
            'precio_dia'   => 95.00,
            'estado'       => 'disponible',
            'imagen'       => 'https://images.unsplash.com/photo-1760405503560-d2e8f9ab0543?w=1920&q=90',
            'imagenes'     => [
                'https://images.unsplash.com/photo-1760405503560-d2e8f9ab0543?w=1920&q=90',
                'https://images.unsplash.com/photo-1747260079034-7509bd36a252?w=1920&q=90',
                'https://images.unsplash.com/photo-1558199099-ab7fa8a61cb4?w=1920&q=90',
            ],
        ]);

        // ── Toyota Camry ─────────────────────────────────────────────────────
        Vehiculo::firstOrCreate(['placa' => 'P-003-TY'], [
            'categoria_id' => $sedan->id,
            'marca'        => 'Toyota',
            'modelo'       => 'Camry',
            'anio'         => 2022,
            'color'        => 'Plata',
            'precio_dia'   => 55.00,
            'estado'       => 'disponible',
            'imagen'       => 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=1920&q=90',
            'imagenes'     => [
                'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=1920&q=90',
                'https://images.unsplash.com/photo-1657872737697-737a2d123ef2?w=1920&q=90',
            ],
        ]);

        // ── Honda CR-V ───────────────────────────────────────────────────────
        Vehiculo::firstOrCreate(['placa' => 'P-004-HN'], [
            'categoria_id' => $suv->id,
            'marca'        => 'Honda',
            'modelo'       => 'CR-V',
            'anio'         => 2023,
            'color'        => 'Gris Urbano',
            'precio_dia'   => 70.00,
            'estado'       => 'disponible',
            'imagen'       => 'https://images.unsplash.com/photo-1748581699671-465009d8e2dd?w=1920&q=90',
            'imagenes'     => [
                'https://images.unsplash.com/photo-1748581699671-465009d8e2dd?w=1920&q=90',
            ],
        ]);

        // ── BMW M3 Competition ───────────────────────────────────────────────
        Vehiculo::firstOrCreate(['placa' => 'P-005-BM'], [
            'categoria_id' => $deportivo->id,
            'marca'        => 'BMW',
            'modelo'       => 'M3 Competition',
            'anio'         => 2023,
            'color'        => 'Azul San Marino',
            'precio_dia'   => 150.00,
            'estado'       => 'disponible',
            'imagen'       => 'https://images.unsplash.com/photo-1585355596414-f1497d5cedcc?w=1920&q=90',
            'imagenes'     => [
                'https://images.unsplash.com/photo-1585355596414-f1497d5cedcc?w=1920&q=90',
                'https://images.unsplash.com/photo-1747868328685-6f276c1fb771?w=1920&q=90',
                'https://images.unsplash.com/photo-1598381502169-ff96d49079ad?w=1920&q=90',
            ],
        ]);

        // ── Mercedes-Benz C300 ───────────────────────────────────────────────
        Vehiculo::firstOrCreate(['placa' => 'P-006-MB'], [
            'categoria_id' => $sedan->id,
            'marca'        => 'Mercedes-Benz',
            'modelo'       => 'C300',
            'anio'         => 2022,
            'color'        => 'Negro Obsidiana',
            'precio_dia'   => 110.00,
            'estado'       => 'disponible',
            'imagen'       => 'https://images.unsplash.com/photo-1592309905620-e5b59f6dcb98?w=1920&q=90',
            'imagenes'     => [
                'https://images.unsplash.com/photo-1592309905620-e5b59f6dcb98?w=1920&q=90',
                'https://images.unsplash.com/photo-1610469167200-3e7b77ddd398?w=1920&q=90',
            ],
        ]);

        // ── Chevrolet Camaro SS ──────────────────────────────────────────────
        Vehiculo::firstOrCreate(['placa' => 'P-007-CV'], [
            'categoria_id' => $deportivo->id,
            'marca'        => 'Chevrolet',
            'modelo'       => 'Camaro SS',
            'anio'         => 2022,
            'color'        => 'Amarillo Rallye',
            'precio_dia'   => 130.00,
            'estado'       => 'disponible',
            'imagen'       => 'https://images.unsplash.com/photo-1607853203379-a5cd4466323a?w=1920&q=90',
            'imagenes'     => [
                'https://images.unsplash.com/photo-1607853203379-a5cd4466323a?w=1920&q=90',
                'https://images.unsplash.com/photo-1593347894771-2bf2b8bc1d68?w=1920&q=90',
                'https://images.unsplash.com/photo-1595223439135-f0cf4832228d?w=1920&q=90',
            ],
        ]);

        // ── Jeep Wrangler Rubicon ────────────────────────────────────────────
        Vehiculo::firstOrCreate(['placa' => 'P-008-JP'], [
            'categoria_id' => $suv->id,
            'marca'        => 'Jeep',
            'modelo'       => 'Wrangler Rubicon',
            'anio'         => 2023,
            'color'        => 'Amarillo Sol',
            'precio_dia'   => 90.00,
            'estado'       => 'disponible',
            'imagen'       => 'https://images.unsplash.com/photo-1565017223338-65283868d810?w=1920&q=90',
            'imagenes'     => [
                'https://images.unsplash.com/photo-1565017223338-65283868d810?w=1920&q=90',
                'https://images.unsplash.com/photo-1569357242413-51a785fa0e3b?w=1920&q=90',
            ],
        ]);

        // ── Mazda CX-5 ──────────────────────────────────────────────────────
        Vehiculo::firstOrCreate(['placa' => 'P-009-MZ'], [
            'categoria_id' => $suv->id,
            'marca'        => 'Mazda',
            'modelo'       => 'CX-5 Grand Touring',
            'anio'         => 2023,
            'color'        => 'Rojo Soul',
            'precio_dia'   => 65.00,
            'estado'       => 'disponible',
            'imagen'       => 'https://images.unsplash.com/photo-1659123780680-5ae0c388dcbc?w=1920&q=90',
            'imagenes'     => [
                'https://images.unsplash.com/photo-1659123780680-5ae0c388dcbc?w=1920&q=90',
            ],
        ]);

        // ── Nissan Frontier Pro-4X ───────────────────────────────────────────
        Vehiculo::firstOrCreate(['placa' => 'P-010-NS'], [
            'categoria_id' => $pickup->id,
            'marca'        => 'Nissan',
            'modelo'       => 'Frontier Pro-4X',
            'anio'         => 2023,
            'color'        => 'Blanco Glaciar',
            'precio_dia'   => 75.00,
            'estado'       => 'disponible',
            'imagen'       => 'https://images.unsplash.com/photo-1624546976185-77760c25c9e2?w=1920&q=90',
            'imagenes'     => [
                'https://images.unsplash.com/photo-1624546976185-77760c25c9e2?w=1920&q=90',
            ],
        ]);

        // ── Toyota Land Cruiser ──────────────────────────────────────────────
        Vehiculo::firstOrCreate(['placa' => 'P-011-TL'], [
            'categoria_id' => $suv->id,
            'marca'        => 'Toyota',
            'modelo'       => 'Land Cruiser 300',
            'anio'         => 2023,
            'color'        => 'Negro',
            'precio_dia'   => 140.00,
            'estado'       => 'disponible',
            'imagen'       => 'https://images.unsplash.com/photo-1588129582944-e2e5297b854a?w=1920&q=90',
            'imagenes'     => [
                'https://images.unsplash.com/photo-1588129582944-e2e5297b854a?w=1920&q=90',
            ],
        ]);
    }
}
