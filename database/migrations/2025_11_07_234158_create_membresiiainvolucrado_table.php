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
        Schema::create('MembresiaInvolucrado', function (Blueprint $table) {
            $table->primary(['codMembresia', 'codigo']);
            $table->foreignId('codMembresia')->constrained('Membresia', 'codMembresia');
            $table->foreignId('codigo')->constrained('users', 'codigo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membresiiainvolucrado');
    }
};
