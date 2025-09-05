<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class UsuarioSeeder extends Seeder{
    public function run(): void{
        Usuario::create([
            'nome' => 'Lucas Matos',
            'email' => 'lucasgenial@hotmail.com',
            'senha' => Hash::make('12345'),
            'perfil_id' => 1 // Administrador
        ]);
    }
}
