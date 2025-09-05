<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CidadeRequest extends FormRequest{

    public function authorize(): bool{
        return true;
    }

    public function rules(): array{
        return [
            'id' => 'nullable|exists:cidades,id',
            'nome' => 'required|string|max:100',
            'uf_id' => 'required|exists:ufs,id',
        ];
    }

    public function messages(): array{
        return [
            'nome.required' => 'O nome da cidade é obrigatório.',
            'nome.max' => 'O nome da cidade deve ter no máximo 100 caracteres.',
            'uf_id.required' => 'A UF é obrigatória.',
            'uf_id.exists' => 'A UF selecionada é inválida.',
        ];
    }
}
