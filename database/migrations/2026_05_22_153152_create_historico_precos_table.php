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
        Schema::create('historicos_precos', function (Blueprint $table) {

            $table->id();

            $table->morphs('historicoavel');

            $table->decimal('preco_antigo', 10, 2);

            $table->decimal('preco_novo', 10, 2);

            $table->text('motivo')->nullable();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historico_precos');
    }
};
