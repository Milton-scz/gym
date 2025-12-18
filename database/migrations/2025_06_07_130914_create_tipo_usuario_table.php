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
        Schema::create('tipoUsuarioPermiso', function (Blueprint $table) {
            $table->foreignId('codTipoUsuarioF')->constrained('TipoUsuario', 'codTipoUsuario')->onDelete('cascade');
            $table->foreignId('codPermisoF')->constrained('permiso', 'codPermiso')->onDelete('cascade');
            $table->primary(['codTipoUsuarioF', 'codPermisoF']); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipoUsuarioPermiso');
    }
};
