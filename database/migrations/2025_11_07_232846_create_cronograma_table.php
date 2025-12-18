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
        Schema::create('Calendario', function (Blueprint $table) {
            $table->bigIncrements('codCalendario');
            $table->string('diaSemana');
            $table->time('horaInicio');
            $table->time('horaFin');
            $table->integer('cupoMaximo');
            $table->boolean('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Calendario');
    }
};
