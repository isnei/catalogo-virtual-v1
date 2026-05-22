<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Representante extends Model
{
    protected $table = 'representantes';

    protected $fillable = [
        'razao_social',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function tabelasPrecos(): BelongsToMany
    {
        return $this->belongsToMany(
            TabelaPreco::class,
            'representantes_tabelas_precos',
            'representante_id',
            'tabela_preco_id'
        );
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