<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('equipo_tecnicos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('equipo_de_trabajo_id')->constrained()->onDelete('cascade');
    $table->foreignId('tecnico_id')->constrained()->onDelete('cascade');
    $table->foreignId('vehiculo_id')->nullable()->constrained()->onDelete('set null');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipo_tecnicos');
    }
};
