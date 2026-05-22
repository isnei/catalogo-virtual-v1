<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AtualizarRepresentanteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'razao_social' => ['required', 'string', 'max:255'],

            'ativo' => ['required', 'boolean'],

            'tabelas_precos' => ['nullable', 'array'],

            'tabelas_precos.*' => [
                'exists:tabelas_precos,id'
            ],
        ];
    }
}