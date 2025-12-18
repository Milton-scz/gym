<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Categoria', function (Blueprint $table) {
            $table->bigIncrements('codCategoria');
            $table->string('nombre');
            $table->string('descripcion', 500);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('Categoria');
    }
};
