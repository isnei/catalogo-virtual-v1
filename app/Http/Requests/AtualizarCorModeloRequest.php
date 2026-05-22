<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AtualizarCorModeloRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'nome' => [
                'required',
                'string',
                'max:255',
            ],

            'codigo_cor' => [
                'nullable',
                'string',
                'max:20',
            ],

            'observacoes' => [
                'nullable',
                'string',
            ],

            'ativo' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'nome' => 'nome',
            'codigo_cor' => 'código da cor',
            'observacoes' => 'observações',
            'ativo' => 'situação',
        ];
    }
}