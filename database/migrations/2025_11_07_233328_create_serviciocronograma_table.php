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
        Schema::create('ServicioCalendario', function (Blueprint $table) {
            $table->primary(['codServicio', 'codCalendario']);
            $table->foreignId('codServicio')->constrained('Servicio', 'codServicio');
            $table->foreignId('codCalendario')->constrained('Calendario', 'codCalendario');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ServicioCalendario');
    }
};
