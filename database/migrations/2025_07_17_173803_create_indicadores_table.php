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
        Schema::create('indicadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operador_id')->constrained('operadores')->onDelete('cascade');
            $table->integer('tma')->nullable();     // apenas para call center
            $table->integer('tmia')->nullable();    // apenas para chat
            $table->integer('qualidade')->nullable();
            $table->integer('retencao')->nullable();
            $table->integer('nps')->nullable();
            $table->integer('upgrade')->nullable();
            $table->date('referencia'); // mês de referência
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indicadores');
    }
};
