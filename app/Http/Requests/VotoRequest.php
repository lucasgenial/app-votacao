<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VotoRequest extends FormRequest{
    public function authorize(): bool{
        return true; // Permitir todos os usuários enviarem
    }

    public function rules(): array{
        return [
            'votos' => 'required|array|min:1',
            'votos.*.acervo_id' => 'required|exists:acervos,id',
            'votos.*.tipo' => 'required|in:like,dislike,em_branco',
        ];
    }

    public function messages(): array{
        return [
            'votos.required' => 'É necessário votar em pelo menos uma obra.',
            'votos.array' => 'O formato dos votos é inválido.',
            'votos.*.acervo_id.required' => 'A obra votada não foi identificada.',
            'votos.*.acervo_id.exists' => 'Uma das obras votadas não existe.',
            'votos.*.tipo.required' => 'Cada voto deve ter um tipo (like, dislike ou em branco).',
            'votos.*.tipo.in' => 'Tipo de voto inválido. Os tipos permitidos são: like, dislike ou em_branco.',
        ];
    }
}
