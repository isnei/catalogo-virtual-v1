<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AtualizarGradeRequest extends FormRequest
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

                Rule::unique('grades', 'nome')
                    ->ignore($this->grade),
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
            'ativo' => 'situação',
        ];
    }

    public function messages(): array
    {
        return [
            'nome.unique' =>
                'Já existe uma grade com este nome.',
        ];
    }
}