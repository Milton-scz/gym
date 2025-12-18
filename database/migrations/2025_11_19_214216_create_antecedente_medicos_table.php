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
        Schema::create('AntecedenteMedico', function (Blueprint $table) {
            $table->bigIncrements('codAntecedente');
            $table->string('enfermedadBase');
            $table->string('operacionLesion');
            $table->date('fechaRegistro');
            $table->foreignId('codUsuarioF')->constrained('users', 'codigo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('AntecedenteMedico');
    }
};