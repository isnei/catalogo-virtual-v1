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
        Schema::create('representantes_tabelas_precos', function (Blueprint $table) {

            $table->id();

            $table->foreignId('representante_id')
                ->constrained('representantes')
                ->cascadeOnDelete();

            $table->foreignId('tabela_preco_id')
                ->constrained('tabelas_precos')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('representantes_tabelas_precos');
    }
};
