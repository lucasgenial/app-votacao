<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RelatorioRequest extends FormRequest{
    public function authorize(): bool{
        return true;
    }

    public function rules(): array{
        return [
            'titulo' => 'required|string|max:255',
            'inicio' => 'required|date',
            'fim' => 'required|date|after_or_equal:inicio',
            'evento_id' => 'required|exists:eventos,id',
            'tipo' => 'required|in:like,dislike,saldo',

            // Campos de caminho (opcionais pois serão preenchidos no backend)
            'caminho_pdf' => 'nullable|string|max:255',
            'caminho_html' => 'nullable|string|max:255',
            'caminho_json' => 'nullable|string|max:255',
            'caminho_zip' => 'nullable|string|max:255',
        ];
    }

    public function messages(){
        return [
            'titulo.required' => 'O título do relatório é obrigatório.',
            'titulo.string' => 'O título do relatório deve ser um texto.',
            'titulo.max' => 'O título do relatório não pode ultrapassar 255 caracteres.',

            'inicio.required' => 'A data de início é obrigatória.',
            'inicio.date' => 'A data de início deve ser uma data válida.',

            'fim.required' => 'A data de fim é obrigatória.',
            'fim.date' => 'A data de fim deve ser uma data válida.',
            'fim.after_or_equal' => 'A data de fim deve ser igual ou posterior à data de início.',

            'evento_id.required' => 'Selecione um evento para o relatório.',
            'evento_id.exists' => 'O evento selecionado é inválido.',

            'tipo.required' => 'Selecione o tipo de relatório (Like, Dislike ou Saldo).',
            'tipo.in' => 'O tipo de relatório deve ser like, dislike ou saldo.',
        ];
    }
}
