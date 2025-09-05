<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nome',
        'email',
        'senha',
        'perfil_id',
        'status',
    ];

    protected $hidden = [
        'senha',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Laravel usa 'password' como padrão, então precisamos informar
     * que o campo correto é 'senha' para autenticação.
     */
    public function getAuthPassword(){
        return $this->senha;
    }

    public function perfil(){
        return $this->belongsTo(Perfil::class);
    }
}
