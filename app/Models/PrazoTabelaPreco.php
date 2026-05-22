<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrazoTabelaPreco extends Model
{
    protected $table = 'prazos_tabelas_precos';

    protected $fillable = [
        'tabela_preco_id',
        'nome',
        'dias',
        'markup',
        'ordem',
        'ativo',
    ];

    protected $casts = [
        'markup' => 'decimal:4',
        'ativo' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function tabelaPreco(): BelongsTo
    {
        return $this->belongsTo(TabelaPreco::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }
}