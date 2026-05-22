<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalvarGradeRequest extends FormRequest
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
                'unique:grades,nome',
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