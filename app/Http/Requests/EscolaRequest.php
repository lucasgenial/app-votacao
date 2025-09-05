<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EscolaRequest extends FormRequest{
    
    public function authorize(): bool{
        return true;
    }

    public function rules(): array{
        return [
            'nome' => 'required|string|max:255',
            'endereco' => 'nullable|string|max:255',
            'cidade_id' => 'required|exists:cidades,id',
            'uf_id' => 'required|exists:ufs,id',
            'nte' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'telefone' => 'nullable|string|max:20',
            'status' => 'boolean',
        ];
    }

    public function messages(): array{
        return [
            'nome.required' => 'O nome da escola é obrigatório.',
            'cidade_id.required' => 'A cidade deve ser informada.',
            'cidade_id.exists' => 'Cidade inválida.',
            'uf_id.required' => 'O estado (UF) deve ser informado.',
            'uf_id.exists' => 'UF inválido.',
            'email.email' => 'Informe um e-mail válido.',
        ];
    }
}
