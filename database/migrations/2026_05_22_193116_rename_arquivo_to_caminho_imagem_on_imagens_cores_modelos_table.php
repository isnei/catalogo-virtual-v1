<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('imagens_cores_modelos', function (Blueprint $table) {

            $table->renameColumn(
                'arquivo',
                'caminho_imagem'
            );

        });
    }

    public function down(): void
    {
        Schema::table('imagens_cores_modelos', function (Blueprint $table) {

            $table->renameColumn(
                'caminho_imagem',
                'arquivo'
            );

        });
    }
};