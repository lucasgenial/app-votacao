<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerfilRequest extends FormRequest{
    /**
     * Determine se o usuário está autorizado a fazer essa solicitação.
     */
    public function authorize(): bool{
        return true;
    }

    /**
     * Obtenha as regras de validação que se aplicam à solicitação.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array{
        $validacao = [
            'nome' => 'required|string|unique|max:255',
            'ativa' => 'required|boolean',
        ];

        return $validacao;
    }

         /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages(){
        return [
            'nome.required' => 'É necessário preencher o campo NOME',
            'nome.unique' => 'O campo NOME já existe',
            'nome.string' => 'O formato da NOME não é válido',
            'nome.max' => 'O campo NOME ultrapassou o tamanho máximo: 100 caracteres',

            'ativa.required' => 'O campo de ativação é obrigatório.',
            'ativa.boolean' => 'O campo ativa deve ser verdadeiro ou falso.',
        ];
    }
}
