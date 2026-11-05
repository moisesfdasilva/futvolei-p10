<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Liga Nacional de Futevôlei é lançada com 12 clubes e craques do futebol nas areias',
                'subtitle' => 'Competição promete equilibrio técnico e disputas acirradas entre camisas pesadas do futebol nacional',
                'url_img' => 'a0001',
                'user_cpf' => '995.963.970-06',
                'source' => 'https://ge.globo.com/outros-esportes/noticia/2025/07/31/liga-nacional-de-futevolei-e-lancada-com-12-clubes-e-craques-do-futebol-nas-areias.ghtml'
            ],
            [
                'title' => 'Futevôlei: regras, benefícios e dicas de alimentação e suplementação',
                'subtitle' => 'Esportes de verão: prática da modalidade ajuda a emagrecer, promovendo perda de entre 450 e 800 calorias por hora',
                'url_img' => 'a0002',
                'user_cpf' => '995.963.970-06',
                'source' => 'https://ge.globo.com/eu-atleta/noticia/futevolei-regras-beneficios-e-dicas-de-alimentacao-e-suplementacao.ghtml'
            ],
            [
                'title' => 'Quais os benefícios do futevôlei e como começar a praticar o esporte',
                'subtitle' => 'Futevôlei é prática popular nas praias e, agora, também em cidades não litorâneas; conheça os benefícios',
                'url_img' => 'a0003',
                'user_cpf' => '995.963.970-06',
                'source' => 'https://www.uol.com.br/vivabem/noticias/redacao/2021/07/21/quais-os-beneficios-do-futevolei-e-como-comecar-a-praticar-o-esporte.htm'
            ],
            [
                'title' => 'Open Nacional de Futevôlei acontece neste fim de semana em Saquarema',
                'subtitle' => 'Cerca de 200 atletas vão participar da 4ª etapa da competição, que acontecerá, de sexta-feira (6) até domingo (8), na Praia da Barrinha',
                'url_img' => 'a0004',
                'user_cpf' => '995.963.970-06',
                'source' => 'https://odia.ig.com.br/saquarema/2026/11/7319328-open-nacional-de-futevolei-acontece-neste-fim-de-semana-em-saquarema.html'
            ],
            [
                'title' => 'Depois das areias cariocas, futevôlei vira onda em SP',
                'subtitle' => 'Praticado em uma “praia” construída no Butantã, modalidade original do Rio é a onda do verão - quem diria? - em São Paulo',
                'url_img' => 'a0005',
                'user_cpf' => '995.963.970-06',
                'source' => 'https://gq.globo.com/Corpo/noticia/2020/02/depois-das-areias-cariocas-futevolei-vira-onda-em-sp.html'
            ],
            [
                'title' => 'Circuito Sul Fluminense de Futevôlei percorre quatro cidades da região com esporte e inclusão social',
                'subtitle' => 'Etapas acontecem em Rio Claro, Barra do Piraí, Volta Redonda e Piraí',
                'url_img' => 'a0006',
                'user_cpf' => '995.963.970-06',
                'source' => 'https://www.rj.gov.br/esporte/circuito-sul-fluminense-futvolei-percorre-quatro-cidades-regiao'
            ],
            [
                'title' => 'Desafio Sul-Americano de Futevôlei acontece este fim de semana',
                'subtitle' => 'Taça Brasil, na Arena PDA, na Ponta D\'Areia, recebe a disputa dentro de sua programação',
                'url_img' => 'a0007',
                'user_cpf' => '995.963.970-06',
                'source' => 'https://odia.ig.com.br/niteroi/2023/09/6708822-desafio-sul-americano-de-futevolei-acontece-este-fim-de-semana.html'
            ],
            [
                'title' => 'RECORD Bahia movimentou o cenário esportivo com a 4ª edição do Salvador Open de Futevôlei',
                'subtitle' => 'O evento já se consolidou no calendário esportivo da Bahia, reunindo atletas de destaque em disputas acirradas, 
                    torcida animada e uma cobertura especial da RECORD Bahia.',
                'url_img' => 'a0008',
                'user_cpf' => '995.963.970-06',
                'source' => 'https://record.r7.com/record-emissoras/nordeste/record-bahia/record-bahia-movimentou-o-cenario-esportivo-com-a-4-edicao-do-salvador-open-de-futevolei-05082026/'
            ]
        ];

        foreach ($articles as $a) {
            Article::create($a);
        }
    }
}
