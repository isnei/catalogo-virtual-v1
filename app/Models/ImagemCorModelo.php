<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImagemCorModelo extends Model
{
    protected $table = 'imagens_cores_modelos';

    protected $fillable = [
        'cor_modelo_id',
        'arquivo',
        'ordem',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function corModelo(): BelongsTo
    {
        return $this->belongsTo(CorModelo::class);
    }
}