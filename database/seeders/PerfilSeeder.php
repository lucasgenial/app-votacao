<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Perfil;

class PerfilSeeder extends Seeder{
    public function run(): void{
        Perfil::create(['nome' => 'Administrador']);
        Perfil::create(['nome' => 'Professor']);
        Perfil::create(['nome' => 'Aluno']);
    }
}
