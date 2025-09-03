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
        Schema::create('endereco_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('endereco_id')->constrained();
            $table->string('alterado_por')->nullable();
            $table->string('campo_alterado')->nullable();
            $table->string('dados_anteriores')->nullable();
            $table->string('dados_novos')->nullable();
            $table->date('data_alteracao')->nullable();
            $table->time('hora_alteracao')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('endereco_logs');
    }
};
