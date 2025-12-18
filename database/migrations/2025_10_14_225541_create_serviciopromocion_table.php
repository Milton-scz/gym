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
        Schema::create('ServicioPromocion', function (Blueprint $table) {
            $table->primary(['codServicio', 'codPromocion']);
            $table->float('precioPromo', 8, 2);
            $table->foreignId('codServicio')->constrained('Servicio', 'codServicio');
            $table->foreignId('codPromocion')->constrained('Promocion', 'codPromocion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ServicioPromocion');
    }
};
