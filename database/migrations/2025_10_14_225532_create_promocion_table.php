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
        Schema::create('Promocion', function (Blueprint $table) {
            $table->bigIncrements('codPromocion');
            $table->string('nombre');
            $table->string('descripcion');
            $table->integer('duracionMeses');
            $table->integer('porcentajeDescuento');
            $table->float('precioTotal', 8, 2);
            $table->boolean('activo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Promocion');
    }
};
