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
        Schema::create('prazos_tabelas_precos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tabela_preco_id')
                ->constrained('tabelas_precos')
                ->cascadeOnDelete();

            $table->string('nome');

            $table->integer('dias');

            $table->decimal('markup', 10, 4);

            $table->integer('ordem')->default(0);

            $table->boolean('ativo')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prazo_tabela_precos');
    }
};
