<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cidade extends Model{
    use HasFactory;

    protected $table = 'cidades';

    protected $fillable = [
        'nome', 
        'uf_id',
        'status'
    ];

    public function uf(){
        return $this->belongsTo(Uf::class);
    }
}
