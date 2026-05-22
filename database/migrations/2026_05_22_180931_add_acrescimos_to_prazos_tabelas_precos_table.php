<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prazos_tabelas_precos', function (Blueprint $table) {

            $table->decimal('acrescimo_percentual', 10, 4)
                ->default(0)
                ->after('markup');

            $table->decimal('acrescimo_valor', 10, 2)
                ->default(0)
                ->after('acrescimo_percentual');
        });
    }

    public function down(): void
    {
        Schema::table('prazos_tabelas_precos', function (Blueprint $table) {

            $table->dropColumn([
                'acrescimo_percentual',
                'acrescimo_valor',
            ]);
        });
    }
};