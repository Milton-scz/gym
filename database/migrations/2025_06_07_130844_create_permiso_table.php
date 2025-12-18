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
    Schema::create('permiso', function (Blueprint $table) {
            $table->bigIncrements('codPermiso');
            $table->foreignId('codOpcionF')->constrained('opcion', 'codOpcion')->onDelete('cascade');
            $table->string('accion'); // Ejemplo: crear, editar, eliminar, ver
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permiso');
    }
};
