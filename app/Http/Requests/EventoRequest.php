<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventoRequest extends FormRequest{
    public function authorize(): bool{
        return true;
    }

    public function rules(): array{
        return [
            'nome'      => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'inicio'    => ['required', 'date'],
            'fim'       => ['required', 'date', 'after_or_equal:inicio'],
        ];
    }

    public function messages(): array{
        return [
            'nome.required'      => 'O campo NOME é obrigatório.',
            'nome.max'           => 'O campo NOME deve ter no máximo 255 caracteres.',
            'inicio.required'    => 'A DATA DE INÍCIO é obrigatória.',
            'fim.required'       => 'A DATA DE FIM é obrigatória.',
            'fim.after_or_equal' => 'A data de fim deve ser igual ou posterior à data de início.',
        ];
    }
}
