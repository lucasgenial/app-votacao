<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Uf extends Model{
    use HasFactory;

    protected $table = 'ufs';

    protected $fillable = [
        'sigla', 
        'nome',
        'status'
    ];

    public function cidades(){
        return $this->hasMany(Cidade::class);
    }
}
