<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalvarConstrucaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'codigo' => [
                'required',
                'string',
                'max:255',
                'unique:construcoes,codigo',
            ],

            'descricao' => [
                'required',
                'string',
            ],

            'imagem' => [
                'nullable',
                'string',
                'max:255',
            ],

            'preco' => [
                'required',
                'numeric',
                'min:0',
            ],

            'observacoes' => [
                'nullable',
                'string',
            ],

            'grade_id' => [
                'nullable',
                'exists:grades,id',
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
            'codigo' => 'código',
            'descricao' => 'descrição',
            'imagem' => 'imagem',
            'preco' => 'preço',
            'observacoes' => 'observações',
            'ativo' => 'situação',
        ];
    }

    public function messages(): array
    {
        return [
            'codigo.unique' =>
                'Já existe uma construção com este código.',
        ];
    }
}