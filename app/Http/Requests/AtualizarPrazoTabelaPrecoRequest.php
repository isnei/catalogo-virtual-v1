<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AtualizarPrazoTabelaPrecoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],

            'dias' => ['required', 'integer', 'min:0'],

            'markup' => ['required', 'numeric', 'min:0'],

            'acrescimo_percentual' => ['required', 'numeric', 'min:0'],

            'acrescimo_valor' => ['required', 'numeric', 'min:0'],

            'ordem' => ['required', 'integer', 'min:0'],

            'ativo' => ['required', 'boolean'],
        ];
    }
}