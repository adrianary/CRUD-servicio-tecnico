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
        Schema::create('ordenes_de_trabajo', function (Blueprint $table) {
            $table->id();
            $table->string('estado');
            $table->date('fecha_creacion');
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->foreignId('equipo_id')->nullable()->constrained('equipos')->onDelete('set null');
            $table->foreignId('tecnico_1_id')->constrained('tecnicos')->onDelete('cascade');
            $table->foreignId('tecnico_2_id')->nullable()->constrained('tecnicos')->onDelete('set null');
            $table->foreignId('vehiculo_id')->nullable()->constrained('vehiculos')->onDelete('set null');
            $table->text('tarea_realizar')->nullable(); 
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes_de_trabajo');
    }
};
