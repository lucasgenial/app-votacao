<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuditoriaRequest extends FormRequest{

    public function authorize(): bool{
        return true;
    }

    public function rules(): array{
        return [
            'evento_id' => 'required|exists:eventos,id',
            'cpf' => 'required|string|max:14',
            'dados' => 'required|json',
            'ip' => 'required|ip',
            'user_agent' => 'nullable|string',
        ];
    }

    public function messages(): array{
        return [
            'evento_id.required' => 'O evento é obrigatório.',
            'evento_id.exists' => 'O evento informado não existe.',
            'cpf.required' => 'O CPF é obrigatório.',
            'dados.required' => 'Os dados da auditoria são obrigatórios.',
            'dados.json' => 'Os dados devem estar em formato JSON válido.',
            'ip.required' => 'O IP é obrigatório.',
            'ip.ip' => 'Formato de IP inválido.',
        ];
    }
}
