<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AtualizarModeloRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'referencia' => [
                'required',
                'string',
                'max:255',

                Rule::unique('modelos', 'referencia')
                    ->ignore($this->modelo),
            ],

            'reduzido' => [
                'required',
                'string',
                'max:255',
            ],

            'preco_base' => [
                'required',
                'numeric',
                'min:0',
            ],

            'observacoes' => [
                'nullable',
                'string',
            ],

            'ativo' => [
                'required',
                'boolean',
            ],

            'construcoes' => [
                'nullable',
                'array',
            ],

            'construcoes.*' => [
                'exists:construcoes,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'referencia.unique' =>
                'Já existe um modelo com esta referência.',
        ];
    }
}