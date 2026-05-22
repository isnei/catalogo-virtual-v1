<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GradeItem extends Model
{
    protected $table = 'grade_itens';

    protected $fillable = [
        'grade_id',
        'numero',
        'ordem',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }
}