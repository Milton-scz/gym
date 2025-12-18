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
        Schema::create('DetalleMembresia', function (Blueprint $table) {
            $table->primary(['codMembresia', 'codServicio']);
            $table->string('tipo');
            $table->integer('cantidad')->default(1);
            $table->float('subTotal')->default(0);
            $table->date('fechaInicio');
            $table->date('fechaFin');
            $table->foreignId('codMembresia')->constrained('Membresia', 'codMembresia');
            $table->foreignId('codServicio')->constrained('Servicio', 'codServicio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('DetalleMembresia');
    }
};
