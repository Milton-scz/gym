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
        Schema::create('DetalleMembresiaPromo', function (Blueprint $table) {
            $table->float('subTotal', 8, 2);
            $table->date('fechaInicio');
            $table->date('fechaFin');
            $table->primary(['codMembresia', 'codPromocion']);
            $table->foreignId('codMembresia')->constrained('Membresia', 'codMembresia');
            $table->foreignId('codPromocion')->constrained('Promocion', 'codPromocion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('DetalleMembresiaPromo');
    }
};