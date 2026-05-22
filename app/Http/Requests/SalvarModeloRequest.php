<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalvarModeloRequest extends FormRequest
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
                'unique:modelos,referencia',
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

    public function attributes(): array
    {
        return [
            'referencia' => 'referência',
            'reduzido' => 'código reduzido',
            'preco_base' => 'preço base',
            'observacoes' => 'observações',
            'ativo' => 'situação',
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