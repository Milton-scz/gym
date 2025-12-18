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
        Schema::create('Pago', function (Blueprint $table) {
            $table->bigIncrements('codPago')->primary();
            $table->float('monto', 8,2);
            $table->date('fechaPago');
            $table->string('metodoPago');
            $table->string('concepto');
            $table->boolean('pagado');
        });    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Pago');
    }
};
