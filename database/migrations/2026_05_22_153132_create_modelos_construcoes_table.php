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
        Schema::create('modelos_construcoes', function (Blueprint $table) {

            $table->id();

            $table->foreignId('modelo_id')
                ->constrained('modelos')
                ->cascadeOnDelete();

            $table->foreignId('construcao_id')
                ->constrained('construcoes')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modelos_construcoes');
    }
};
