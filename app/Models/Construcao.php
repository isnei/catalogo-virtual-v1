<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Construcao extends Model
{
    protected $table = 'construcoes';

    protected $fillable = [
        'codigo',
        'descricao',
        'imagem',
        'preco',
        'observacoes',
        'ativo',
    ];

    protected $casts = [
        'preco' => 'decimal:2',
        'ativo' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function modelos(): BelongsToMany
    {
        return $this->belongsToMany(
            Modelo::class,
            'modelos_construcoes',
            'construcao_id',
            'modelo_id'
        );
    }

    public function grades(): BelongsToMany
    {
        return $this->belongsToMany(
            Grade::class,
            'construcoes_grades',
            'construcao_id',
            'grade_id'
        );
    }

    public function historicosPrecos(): MorphMany
    {
        return $this->morphMany(
            HistoricoPreco::class,
            'historicoavel'
        );
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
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