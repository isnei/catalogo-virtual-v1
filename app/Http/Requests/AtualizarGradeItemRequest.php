<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AtualizarGradeItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'numero' => [
                'required',
                'string',
                'max:50',
            ],

            'ordem' => [
                'required',
                'integer',
                'min:0',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'numero' => 'número',
            'ordem' => 'ordem',
        ];
    }
}