<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TabelaPreco extends Model
{
    protected $table = 'tabelas_precos';

    protected $fillable = [
        'nome',
        'observacoes',
        'ativa',
    ];

    protected $casts = [
        'ativa' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function prazos(): HasMany
    {
        return $this->hasMany(PrazoTabelaPreco::class);
    }

    public function representantes(): BelongsToMany
    {
        return $this->belongsToMany(
            Representante::class,
            'representantes_tabelas_precos',
            'tabela_preco_id',
            'representante_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeAtivas($query)
    {
        return $query->where('ativa', true);
    }
}