<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AtualizarImagemCorModeloRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'caminho_imagem' => [
                'required',
                'string',
                'max:255',
            ],

            'ordem' => [
                'required',
                'integer',
                'min:0',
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
            'caminho_imagem' => 'imagem',
            'ordem' => 'ordem',
            'ativo' => 'situação',
        ];
    }
}