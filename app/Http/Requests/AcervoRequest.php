<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AcervoRequest extends FormRequest{

    public function authorize(): bool{
        // Você pode adicionar lógica aqui para verificar permissões específicas.
        return true;
    }

    public function rules(): array{
        $regras = [
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'descricao_curta' => 'required|string',
            'descricao_visual' => 'required|string',
            'escola_id' => 'required|exists:escolas,id',
            'evento_id' => 'required|exists:eventos,id',
            'imagem' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240', // máx. 10MB
        ];

        // Verifica se é um PUT (edição)
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $regras['imagem'] = 'required|image|mimes:jpeg,png,jpg,gif|max:10240'; // máx. 10MB
        } else {
            // Criação exige imagem
            $regras['imagem'] = 'required|image|mimes:jpeg,png,jpg,gif|max:10240'; // máx. 10MB
        }

        return $regras;
    }

    public function messages(): array{
        return [
            'titulo.required' => 'O campo título é obrigatório.',
            'autor.required' => 'O campo autor é obrigatório.',
            'descricao_curta' => 'O campo descrição curta é obrigatório.',
            'descricao_visual' => 'O campo descrição visual é obrigatório.',

            'escola_id.required' => 'A escola é obrigatória.',
            'escola_id.exists' => 'A escola selecionada não existe.',
            'evento_id.required' => 'O evento é obrigatório.',

            'imagem.required' => 'A imagem é obrigatória.',
            'imagem.image' => 'O arquivo enviado deve ser uma imagem válida.',
            'imagem.mimes' => 'A imagem deve ser do tipo: jpeg, png, jpg ou gif.',
            'imagem.max' => 'A imagem não pode ultrapassar 10MB.',
        ];
    }
}
