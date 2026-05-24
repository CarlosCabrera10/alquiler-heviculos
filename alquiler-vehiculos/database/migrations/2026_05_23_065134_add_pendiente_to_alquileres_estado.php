<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE alquileres MODIFY estado ENUM('pendiente','activo','finalizado','cancelado') NOT NULL DEFAULT 'pendiente'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE alquileres MODIFY estado ENUM('activo','finalizado','cancelado') NOT NULL DEFAULT 'activo'");
    }
};
