<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model{
    use HasFactory;

    protected $table = 'eventos';

    protected $fillable = [
        'nome',
        'descricao',
        'inicio',
        'fim',
        'status',
    ];

    protected $casts = [
        'inicio' => 'date:d/m/Y',
        'fim'    => 'date:d/m/Y',
        'ativa'  => 'boolean',
    ];

    public function acervos(){
        return $this->hasMany(Acervo::class, 'evento_id');
    }
}
