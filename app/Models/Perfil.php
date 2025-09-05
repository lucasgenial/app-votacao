<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Perfil extends Model{
    use HasFactory;

    protected $table = 'perfis';

    protected $fillable = [
        'nome',
        'status',
    ];

    public function usuarios(){
        return $this->hasMany(Usuario::class);
    }
}
