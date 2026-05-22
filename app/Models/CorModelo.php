<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CorModelo extends Model
{
    protected $table = 'cores_modelos';

    protected $fillable = [
        'modelo_id',
        'nome',
        'codigo_cor',
        'observacoes',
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

    public function modelo(): BelongsTo
    {
        return $this->belongsTo(Modelo::class);
    }

    public function imagens(): HasMany
    {
        return $this->hasMany(ImagemCorModelo::class);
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