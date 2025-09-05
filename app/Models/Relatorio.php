<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Relatorio extends Model{

    protected $table = 'relatorios';

    protected $fillable = [
        'titulo',
        'evento_id',
        'usuario_id',
        'tipo',
        'slug',
        'inicio',
        'fim',
        'caminho_pdf',
        'caminho_html',
        'caminho_zip',
        'status',
    ];

    public function evento(){
        return $this->belongsTo(Evento::class);
    }

    public function usuario(){
        return $this->belongsTo(Usuario::class);
    }
}
