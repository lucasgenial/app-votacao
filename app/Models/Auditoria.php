<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Auditoria extends Model{
    use HasFactory;

    protected $table = 'auditorias';

    protected $fillable = [
        'evento_id',
        'cpf',
        'votos',
        'ip',
        'user_agent',
        'registrado_em'
    ];

    protected $casts = [
        'votos' => 'array',
        'registrado_em' => 'datetime',
    ];
}
