<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias_vehiculo')->onDelete('restrict');
            $table->string('marca');
            $table->string('modelo');
            $table->year('anio');
            $table->string('placa', 10)->unique();
            $table->string('color');
            $table->decimal('precio_dia', 8, 2);
            $table->enum('estado', ['disponible', 'alquilado', 'mantenimiento'])->default('disponible');
            $table->string('imagen')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
