<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UsuarioRequest extends FormRequest{
    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        return [
            'nome' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
            'senha' => [
                'sometimes',
                'nullable',
                'min:6',
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('usuarios')->ignore($this->id),
            ],
            'perfil_id' => [
                'required',
                'exists:perfis,id',
            ],
        ];
    }

    public function messages(): array {
        return [
            'nome.required' => 'É necessário preencher o campo NOME',
            'nome.string' => 'O formato do NOME não é válido',
            'nome.min' => 'O campo NOME precisa conter pelo menos 3 caracteres',
            'nome.max' => 'O campo NOME ultrapassou o tamanho máximo de 255 caracteres',

            'senha.min' => 'A SENHA deverá conter no mínimo 6 caracteres',

            'email.required' => 'É necessário preencher o campo EMAIL',
            'email.email' => 'O formato do EMAIL é inválido',
            'email.unique' => 'O EMAIL já está em uso',

            'perfil_id.required' => 'É necessário informar o campo PERFIL',
            'perfil_id.exists' => 'O PERFIL selecionado é inválido',
        ];
    }
}
