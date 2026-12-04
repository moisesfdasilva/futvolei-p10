<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $pages = [
            [
                'name' => 'Página Inicial',
                'url' => '/home'],
            [
                'name' => 'Aulas', 
                'url' => '/practice'
            ],
            [
                'name' => 'Torneios',
                'url' => '/champ'
            ],
            [
                'name' => 'Aluguel', 
                'url' => '/rent'
            ],
            [
                'name' => 'Suporte Técnico',
                'url' => '/support'
            ],
            [
                'name' => 'Iniciar Sessão',
                'url' => '/login'
            ],
            [
                'name' => 'Cadastrar',
                'url' => '/register'
            ],
            [
                'name' => 'Contato',
                'url' => '/contact'
            ]
        ];

        foreach ($pages as $p) {
            Page::create($p);
        }
    }
}
