<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Escola extends Model{
    use HasFactory;

    protected $table = 'escolas';

    protected $fillable = [
        'nome',
        'endereco',
        'cidade_id',
        'uf_id',
        'nte',
        'email',
        'telefone',
        'status',
    ];

    public function cidade(){
        return $this->belongsTo(Cidade::class);
    }

    public function uf(){
        return $this->belongsTo(Uf::class);
    }
}
