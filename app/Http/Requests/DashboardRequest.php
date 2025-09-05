<?php

// app/Http/Requests/DashboardRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DashboardRequest extends FormRequest{
    public function rules(){
        return [
            'evento_id' => 'nullable|integer|exists:eventos,id',
            'data' => 'nullable|date',
        ];
    }
}
