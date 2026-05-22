<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Modelo extends Model
{
    protected $table = 'modelos';

    protected $fillable = [
        'referencia',
        'reduzido',
        'preco_base',
        'observacoes',
        'ativo',
    ];

    protected $casts = [
        'preco_base' => 'decimal:2',
        'ativo' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function cores(): HasMany
    {
        return $this->hasMany(CorModelo::class);
    }

    public function construcoes(): BelongsToMany
    {
        return $this->belongsToMany(
            Construcao::class,
            'modelos_construcoes',
            'modelo_id',
            'construcao_id'
        );
    }

    public function historicosPrecos(): MorphMany
    {
        return $this->morphMany(
            HistoricoPreco::class,
            'historicoavel'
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