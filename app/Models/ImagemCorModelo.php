<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImagemCorModelo extends Model
{
    use HasFactory;

    protected $table = 'imagens_cores_modelos';

    protected $fillable = [
        'cor_modelo_id',
        'caminho_imagem',
        'ordem',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    public function corModelo(): BelongsTo
    {
        return $this->belongsTo(CorModelo::class);
    }
}