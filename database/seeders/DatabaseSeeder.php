<?php

namespace Database\Seeders;

use Database\Seeders\PerfilSeeder;
use Database\Seeders\UsuarioSeeder;
use Database\Seeders\UfSeeder;
use Database\Seeders\CidadesBahiaSeeder;
use Database\Seeders\EscolaSeeder;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder{
    /**
     * Seed the application's database.
     */
    public function run(): void{
        $this->call([
            PerfilSeeder::class,
            UsuarioSeeder::class,
            UfSeeder::class,
            CidadesBahiaSeeder::class,
            //EscolaSeeder::class,
        ]);
    }
}
