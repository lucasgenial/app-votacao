<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Acervo extends Model{
    use HasFactory;

    protected $table = 'acervos';

    protected $fillable = [
        'titulo',
        'autor',
        'descricao_curta',
        'descricao_visual',
        'imagem',
        'slug',
        'status',
        'escola_id',
        'evento_id',
    ];

    public function escola(){
        return $this->belongsTo(Escola::class);
    }

    public function evento(){
        return $this->belongsTo(Evento::class);
    }
}
