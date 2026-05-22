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
        Schema::create('imagens_cores_modelos', function (Blueprint $table) {

            $table->id();

            $table->foreignId('cor_modelo_id')
                ->constrained('cores_modelos')
                ->cascadeOnDelete();

            $table->string('arquivo');

            $table->integer('ordem')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('imagem_cor_modelos');
    }
};
