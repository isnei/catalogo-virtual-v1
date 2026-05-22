<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('imagens_cores_modelos', function (Blueprint $table) {

            $table->boolean('ativo')
                ->default(true)
                ->after('ordem');

        });
    }

    public function down(): void
    {
        Schema::table('imagens_cores_modelos', function (Blueprint $table) {

            $table->dropColumn('ativo');

        });
    }
};