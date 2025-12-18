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
        Schema::create('EvaluacionFisica', function (Blueprint $table) {
            $table->bigIncrements('codEvaluacion');
            $table->decimal('peso', 8, 2);
            $table->decimal('altura', 8, 2);
            $table->string('observacion');
            $table->date('fechaEvaluacion');
            $table->string('fotoProgreso')->nullable();
            $table->foreignId('codUsuarioF')->constrained('users', 'codigo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('EvaluacionFisica');
    }
};