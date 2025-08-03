<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('ordenes_de_trabajo', function (Blueprint $table) {
        $table->dropForeign(['tecnico_1_id']);
        $table->dropForeign(['tecnico_2_id']);
        $table->dropColumn(['tecnico_1_id', 'tecnico_2_id']);
        $table->foreignId('equipo_de_trabajo_id')->nullable()->constrained()->onDelete('set null');
    
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
