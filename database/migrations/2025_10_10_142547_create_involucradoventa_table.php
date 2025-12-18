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
        Schema::create('InvolucradoVenta', function (Blueprint $table) {
            $table->primary(['codVenta', 'codigo']);
            $table->foreignId('codVenta')->constrained('Venta', 'codVenta');
            $table->foreignId('codigo')->constrained('users', 'codigo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('InvolucradoVenta');
    }
};
