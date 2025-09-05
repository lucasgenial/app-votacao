<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UfRequest extends FormRequest{

    public function authorize(): bool{
        return true;
    }

    public function rules(): array{
        return [
            'id' => 'nullable|exists:ufs,id',
            'sigla' => 'required|string|max:2|unique:ufs,sigla,' . $this->id,
            'nome' => 'required|string|max:100',
        ];
    }

    public function messages(): array{
        return [
            'sigla.required' => 'A sigla da UF é obrigatória.',
            'sigla.max' => 'A sigla da UF deve ter no máximo 2 caracteres.',
            'sigla.unique' => 'Essa sigla de UF já está cadastrada.',
            'nome.required' => 'O nome da UF é obrigatório.',
            'nome.max' => 'O nome da UF deve ter no máximo 100 caracteres.',
        ];
    }
}
