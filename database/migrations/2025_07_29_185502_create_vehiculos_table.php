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
            $table->string('marca')->nullable(); // Añadido
            $table->string('modelo');
            $table->string('patente')->unique()->nullable(); // Añadido. Patente suele ser única y a veces opcional.
            $table->integer('anio')->nullable(); // Añadido
            $table->string('imagen')->nullable();
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
