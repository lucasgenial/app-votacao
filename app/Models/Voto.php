<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Voto extends Model{
    use HasFactory;

    protected $table = 'votos';

    protected $fillable = [
        'acervo_id',
        'cpf',
        'tipo',
        'ip',
        'user_agent',
    ];

    public function acervo(){
        return $this->belongsTo(Acervo::class);
    }
}
