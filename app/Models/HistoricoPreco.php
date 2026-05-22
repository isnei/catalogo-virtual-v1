<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class HistoricoPreco extends Model
{
    protected $table = 'historicos_precos';

    protected $fillable = [
        'preco_antigo',
        'preco_novo',
        'motivo',
        'user_id',
    ];

    protected $casts = [
        'preco_antigo' => 'decimal:2',
        'preco_novo' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function historicoavel(): MorphTo
    {
        return $this->morphTo();
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}