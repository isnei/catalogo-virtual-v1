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
        Schema::create('cores_modelos', function (Blueprint $table) {

            $table->id();

            $table->foreignId('modelo_id')
                ->constrained('modelos')
                ->cascadeOnDelete();

            $table->string('nome');

            $table->string('codigo_cor', 20)->nullable();

            $table->text('observacoes')->nullable();

            $table->boolean('ativo')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cor_modelos');
    }
};
