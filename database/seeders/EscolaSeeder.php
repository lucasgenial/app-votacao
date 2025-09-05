<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Uf;
use App\Models\Cidade;
use App\Models\Escola;

class EscolaSeeder extends Seeder{
    /**
     * Seed para cadastrar escolas do NTE 27.
     * Certifique-se de que o UfSeeder e CidadesBahiaSeeder foram executados antes deste.
     * Se a UF "BA" ou as cidades não existirem, uma mensagem de erro será exibida.
     */
    public function run(): void{
        $uf = Uf::where('sigla', 'BA')->first();
        if (!$uf) {
            $this->command->error('UF BA não encontrada.');
            return;
        }

        $cidades = Cidade::where('uf_id', $uf->id)
            ->whereIn('nome', ['Porto Seguro', 'Santa Cruz Cabrália', 'Eunápolis', 'Belmonte'])
            ->get()
            ->keyBy('nome');

        $escolas = [
            [
                'nome' => 'Colégio Estadual Elba Ramalho',
                'cidade_nome' => 'Porto Seguro',
                'endereco' => 'Distrito de Trancoso',
                'nte' => 'NTE‑27',
                'email' => null,
                'telefone' => null,
            ],
            [
                'nome' => 'Colégio Estadual Costa e Silva',
                'cidade_nome' => 'Belmonte',
                'endereco' => 'Belmonte',
                'nte' => 'NTE‑27',
                'email' => null,
                'telefone' => null,
            ],
            [
                'nome' => 'Colégio Estadual Armando Ribeiro Carneiro',
                'cidade_nome' => 'Eunápolis',
                'endereco' => 'Eunápolis',
                'nte' => 'NTE‑27',
                'email' => null,
                'telefone' => null,
            ],
            [
                'nome' => 'Colégio Estadual Clóvis Adolpho Stolze',
                'cidade_nome' => 'Porto Seguro',
                'endereco' => 'Centro',
                'nte' => 'NTE‑27',
                'email' => 'clovis@educacao.ba.gov.br',
                'telefone' => '(73) 99999-0001',
            ],
            [
                'nome' => 'Colégio Estadual Arraial d’Ajuda',
                'cidade_nome' => 'Porto Seguro',
                'endereco' => 'Arraial d’Ajuda',
                'nte' => 'NTE‑27',
                'email' => 'arraial@educacao.ba.gov.br',
                'telefone' => '(73) 99999-0002',
            ],
        ];

        foreach ($escolas as $data) {
            $cidade = $cidades[$data['cidade_nome']] ?? null;
            if (!$cidade) {
                $this->command->warn("Cidade {$data['cidade_nome']} não encontrada. Pulando escola {$data['nome']}.");
                continue;
            }

            Escola::firstOrCreate(
                ['nome' => $data['nome']],
                [
                    'cidade_id' => $cidade->id,
                    'uf_id' => $uf->id,
                    'endereco' => $data['endereco'],
                    'nte' => $data['nte'],
                    'email' => $data['email'],
                    'telefone' => $data['telefone'],
                ]
            );
        }
    }
}
