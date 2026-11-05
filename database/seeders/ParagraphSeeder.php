<?php

namespace Database\Seeders;

use App\Models\Paragraph;
use Illuminate\Database\Seeder;

class ParagraphSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $paragraphs = [
            [
                'text' => 'A Liga Nacional de Futevôlei chega a mais edição em 2025, com promessa de equilíbrio e camisas pesadas competindo pelo título nas areias brasileiras. Com 12 equipes — 11 da Série A do Brasileirão e o Goiás, da Série B — a competição promete equilíbrio técnico e disputas acirradas entre camisas pesadas do futebol nacional. Em quadra, as duplas serão representadas por um ex-jogador de futebol do clube e um atleta profissional de futevôlei. Esse formato tem atraído a atenção de torcedores e ampliado o alcance da modalidade no país.',
                'article_id' => 1
            ],
            [
                'text' => 'Em evento em um Hotel na Barra da Tijuca, Rio de Janeiro, o torneio foi oficialmente apresentado. Representantes de todos os clubes e boa parte dos capitães marcaram presença no local. Entre os destaques confirmados na competição estão nomes conhecidos do futebol brasileiros, como Maicon (Grêmio), Diego Souza (Sport), Dagoberto (São Paulo), Alex Dias (Goiás), Breitner (Santos), Dinelson (Corinthians) Felipe Adão (Botafogo) e Zé Luis (bahia).',
                'article_id' => 1
            ],
            [
                'text' => 'Além de atletas de futevôlei e ex-jogadores de futebol, o evento contou com a presença de representantes do Ministério do Esporte e de Paulo Maciel, presidente do Comitê Brasileiro de Clubes (CBC).',
                'article_id' => 1
            ],
            [
                'text' => 'A classificatória tem a participação dos 12 clubes, que competem em um grupo único. Os quatro melhores times da primeira fase disputam as semifinais e a final. Em caso de vitória por 2x0, são 3 pontos para o vencedor e 0 para o perdedor. Vitória por 2x1, 2 pontos para o vencedor e 1 para o perdedor. Os quatro melhores se classificam para as semifinais. Cada clube pode inscrever 11 atletas no evento, mas, por rodada, utilizar cinco.',
                'article_id' => 1
            ],
            [
                'text' => 'Em 2024, o título ficou com o Botafogo, e a expectativa é de uma disputa ainda mais acirrada nesta temporada. O campeonato começa nesta sexta-feira (01) e tem a transmissão do Sportv.',
                'article_id' => 1
            ],
            [
                'text' => 'Originado nas praias do Rio de Janeiro em 1960, o futevôlei se espalhou pelo Brasil e já atravessou o mundo, chegando a Estados Unidos, Europa e Ásia. Sucesso entre jogadores de futebol, o esporte faz a cabeça também tanto de atletas dedicados quanto daqueles em busca de diversão de fim de semana, com uma modalidade que é a cara do versão brasileiro: descontraída, atlética e praiana.',
                'article_id' => 2
            ],
            [
                'text' => 'As regras do jogo são similares às do vôlei, mas usando pés, pernas e cabeça; como no futebol, vale tudo menos os braços, antebraços e as mãos. É um esporte com bola, numa quadra de vôlei de praia, com as medidas de 9 m de largura e 18 m de comprimento, dividida ao meio por uma rede com 2,20 m de altura. A nível internacional existem duas entidades reguladoras da modalidade: a Federação Internacional de Futevôlei e a Federação Europeia de Futevôlei. No Brasil, o órgão principal é a CBFv - Confederação Brasileira de Futevôlei.',
                'article_id' => 2
            ],
            [
                'text' => 'A competição é composta por dois (2x2), três (3x3) ou quatro (4x4) jogadores de cada lado da quadra, mas oficialmente mesmo, só existe a primeira opção. Como no vôlei, é permitido um máximo de três toques na bola, podendo passar para o outro lado do campo, por cima da rede, de primeira, ou de segunda. O jogo é disputado em sets (de 18 pontos, sem vantagem). Os fundamentos são basicamente saque, recepção, passe, ataque e defesa. Mas, diferentemente do vôlei, só se usa pé, coxa, peito, cabeça e ombro. Nada de mãos e braços!',
                'article_id' => 2
            ],
            [
                'text' => 'O que pode usar: Pé; Coxa; Ombro; Peito; e Cabeça',
                'article_id' => 2
            ],
            [
                'text' => 'O peito é geralmente utilizado por homens e o ombro é importante para as mulheres na hora de receber a bola. Existem, principalmente, dois tipos de ataque: O de cabeça, mais comum; e o shark attack, na tradução, ataque de tubarão (originado do ex-atleta Leo Tubarão), que é com o pé.',
                'article_id' => 2
            ],
            [
                'text' => 'Fundamentos: Saque; Recepção; Passe; Ataque; e Defesa',
                'article_id' => 2
            ],
            [
                'text' => 'Especializado no shark attack, o atleta Anderson Águia, de 37 anos, é um dos maiores expoentes do esporte no Rio de Janeiro, com quatro vitórias mundiais, seis brasileiras e duas da Liga Nacional. Nascido em Alcântara, São Gonçalo, e criado na favela da Rocinha, Águia diz que o futevôlei mudou a sua vida. Hoje, a paixão virou negócio, e ele já conta com seis unidades de treinamento na Barra da Tijuca e um CT em Portugal, além de um projeto social voltado para crianças e adolescentes de comunidades locais, com idades entre entre 9 e 17 anos.',
                'article_id' => 2
            ],
            [
                'text' => '– O futevôlei hoje está explodindo. O maior evento de futevôlei no Rio chama-se TAFC, Team Águia Footvolley Cup, que é o nosso projeto. Eu me formei em administração de empresa e fiz MBA em gestão de negócio, com o objetivo de trazer essa expertise para a disseminação do esporte. Em paralelo, também jogo futevôlei há 26 anos e tenho um projeto social para crianças de comunidade porque conheci o futevôlei na favela da Rocinha – conta Águia.',
                'article_id' => 2
            ],
            [
                'text' => 'O esporte não costuma ser ensinado nas escolas, nem mesmo na faculdade de Educação Física. Mas é muito comum andar pela orla das praias encontrar gente botando a bola para o alto com o pé. Águia, que abraçou a causa, roda o Brasil oferecendo um workshop para educadores físicos entenderem a didática do futevôlei e deu a dica: “Não precisa ter noção de futebol para aprender a jogar futevôlei”.',
                'article_id' => 2
            ],
            [
                'text' => '– É um trabalho de repetição e uma questão de equilíbrio. É claro que quem joga futebol vai ter mais facilidade para acelerar esse processo de evolução por estar mais familiarizado com a bola no pé, mas não é um limitador – garante Águia.',
                'article_id' => 2
            ],
            [
                'text' => 'A modalidade trabalha principalmente as musculaturas de: Abdômen; Glúteos; Coxas; e Panturrilhas.',
                'article_id' => 2
            ],
            [
                'text' => 'Além disso, faz uma mescla importante entre trabalho de força e aeróbico, ajudando a: Emagrecer, perde-se de 450 a 800 calorias em uma hora de atividade intensa; Manter a saúde cardiovascular; Combater perda óssea e muscular; e Manter os níveis de vitamina D, já que é realizada ao ar livre, sob o sol, o que é fundamental para sintetizar esta vitamina.',
                'article_id' => 2
            ],
            [
                'text' => 'Mas não esqueça de: Usar filtro solar para evitar problemas de saúde, especialmente o câncer de pele; e Reforçar a hidratação.',
                'article_id' => 2
            ],
            [
                'text' => 'Provavelmente já pipocou na sua timeline algumas pessoas praticando beach tennis ou até mesmo futevôlei. Nesse momento pandêmico, parece que essas são as modalidades que acolheram as pessoas e inúmeros lugares se estruturaram, mesmo em cidades não litorâneas, para receber essas práticas. Hoje em dia, há uma série de quadras que proporcionam essa forma de lazer e de esporte às pessoas.',
                'article_id' => 3
            ],
            [
                'text' => 'O futevôlei, assim como o beach tennis, é uma modalidade que traz inúmeros benefícios à saúde e trabalha diversos grupos musculares ao mesmo tempo. É uma atividade que reúne movimentos do futebol e do vôlei tradicionais, mas que, normalmente, é praticada na areia.',
                'article_id' => 3
            ],
            [
                'text' => '"Existem alguns detalhes que diferenciam as práticas de futevôlei, vôlei de praia e vôlei de quadra. Por exemplo, no futevôlei, uma das regras é não utilizar as mãos, e no momento de atacar, utilizar o pé ou a cabeça. Para os homens as regras de contato com a bola são os pés, peito e cabeça e para as mulheres são os pés, ombro, e cabeça", aponta Felipe Melim, personal trainer especialista em treinamento funcional e emagrecimento.',
                'article_id' => 3
            ],
            [
                'text' => 'Devido à areia, o gasto calórico pode ser maior do que em outros esportes coletivos, relata Fernanda Oliveira, profissional de educação física especializada em treinamento funcional e reabilitação em lesões. "A areia macia faz com que o deslocamento seja mais lento, exigindo mais produção de força dos membros inferiores", reforça.',
                'article_id' => 3
            ],
            [
                'text' => '"É um esporte que exige o treino global para membros superiores e inferiores e, como dito anteriormente, para se movimentar dentro da quadra, você precisa de forças nas pernas, já que areia é um fator que pode dificultar".',
                'article_id' => 3
            ],
            [
                'text' => 'Então, a partir disso, Fernanda ressalta que é importante treinar membros específicos, como "quadríceps (coxa), glúteo, isquiotibiais(posteriores de coxa) e gastrocnêmio (panturrilha)". Além da parte inferior, a profissional enfatiza que o futevôlei absorve outros músculos, como o uso do tronco e cabeça para armar jogadas. "Então, fortalecer a região do peitoral, dorsal e core (complexo de músculos da região abdominal e lombar) são primordiais para um desempenho melhor durante a prática".',
                'article_id' => 3
            ],
            [
                'text' => 'Ainda no condicionamento físico, o futevôlei pode ser um bom aliado para melhorar o sistema cardiovascular e muscular. "A dinâmica necessária para praticar o esporte conta com mudança de direção, aceleração, desaceleração e um gesto técnico que exige do corpo humano", salienta.',
                'article_id' => 3
            ],
            [
                'text' => 'E, além das melhorias físicas, o esporte pode auxiliar na coordenação motora. "É uma modalidade em que o praticante precisa tomar decisões rápidas e coordenadas. Então, treinar essas ações utilizando tronco e pernas aumenta a percepção sobre movimentos básicos e melhora a coordenação motora como um todo", ressalta Fernanda Oliveira.',
                'article_id' => 3
            ],
            [
                'text' => 'Segundo Felipe Melim, antes de iniciar na prática do futevôlei, é importante estar atento ao aquecimento. "Preparar o corpo para a atividade e adaptá-lo na areia", reforça. "Por ser um lugar com solo irregular é preciso uma adaptação anterior ao ambiente", completa.',
                'article_id' => 3
            ],
            [
                'text' => 'De acordo com Fernanda Oliveira, a princípio, o futevôlei não oferece nenhuma contraindicação. No entanto, ela ressalta alguns pontos: "esse é um esporte de alto gasto energético, portanto, o praticante deve procurar um médico para avaliar sua condição atual de saúde. O professor poderá acompanhar a evolução do aluno ao longo do tempo em caso de doenças crônicas como diabetes e hipertensão".',
                'article_id' => 3
            ],
            [
                'text' => 'Fernanda ainda reforça que é importante que alunos com sobrepeso ou obesos tomarem cuidados e iniciarem a atividade com mais cautela. "As articulações já estão expostas ao sobrepeso natural e seus corpos e serão exigidas ainda mais quando iniciar as práticas esportivas", finaliza.',
                'article_id' => 3
            ],
            [
                'text' => 'O futevôlei foi um dos esportes que ganhou mais adeptos durante a pandemia, já que sua dinâmica permite certa distância entre cada atleta e o esporte acontece em ambientes abertos ou bem ventilados. Para Bruno Lazaretti, empresário e dono de quadras de futevôlei em Guarulhos, o esporte só ficou atrás da bicicleta.',
                'article_id' => 3
            ],
            [
                'text' => '"A procura por espaço para a prática foi tão grande que, hoje, temos mais de 300 arenas em São Paulo, mesmo durante a pandemia".',
                'article_id' => 3
            ],
            [
                'text' => 'Ele conta que, antes da primeira paralisação, ainda em março de 2020, seu espaço contava com apenas 35 alunos, mas esse número cresceu. "Hoje já estamos na casa dos 100 alunos e 30% da folha é composta por mulheres". Bruno diz ainda que atende todas as faixas etárias em seu espaço e possui praticantes de 10 a 56 anos de idade e que, normalmente, as aulas são feitas em grupo de três a seis participantes.',
                'article_id' => 3
            ],
            [
                'text' => 'Para abrigar o espaço, o empresário diz que foi preciso se adaptar. "O futevôlei nasceu no Rio de Janeiro, ou seja, em uma praia, então foi necessário pensar em uma estrutura de praia, com quadras de areia. Inclusive, essa areia é um pouco diferente das areias convencionais, encontradas nas praias. Isso facilita e ajuda no desenvolvimento dos jogadores".',
                'article_id' => 3
            ],
            [
                'text' => 'No seu espaço, Bruno ainda afirma que o futevôlei não é ensinado apenas na prática. Em sua grade curricular, ele possui professores adaptados para dar aulas teóricas aos alunos, que aprendem os reais benefícios do esporte, além das jogadas e qual a melhor forma para executá-las.',
                'article_id' => 3
            ],
            [
                'text' => 'Se você quer começar no esporte, não deixe avaliar sua saúde antes e depois procure um ambiente em sua cidade para a prática esportiva.',
                'article_id' => 3
            ],
            [
                'text' => 'A cidade de Saquarema sedia, a partir desta sexta-feira (6), a 4ª etapa do Open Nacional de Futevôlei, o campeonato brasileiro da categoria. Ao todo, cerca de 200 atletas participarão da competição, que tem apoio da Prefeitura de Saquarema, por meio da Secretaria Municipal de Turismo e Eventos, e reunirá alguns dos nomes mais importantes do esporte nacional em uma arena na Praia da Barrinha até o domingo (8).',
                'article_id' => 4
            ],
            [
                'text' => 'Entre os competidores que estarão na Barrinha neste fim de semana, está um dos melhores jogadores de futevôlei do mundo. Natural de São Fidélis, no Norte do Rio, Tavinho, que faz dupla com Gui e lidera o ranking nacional da categoria, é conhecido como o “CR7 do futevôlei”, em uma referência ao futebolista português Cristiano Ronaldo.',
                'article_id' => 4
            ],
            [
                'text' => 'O Open Nacional de Futevôlei é mais do que um simples campeonato; é uma oportunidade para o público, em geral, praticar o esporte. Na sexta-feira, às 16h, haverá na Praia da Barrinha uma clínica de futevôlei realizada pelo programa Atletas do Futuro, da Prefeitura de Saquarema. Um pouco antes, às 15h, será realizada uma iniciativa de educação ambiental promovida pelo Programa Bandeira Azul.',
                'article_id' => 4
            ],
            [
                'text' => '“Sediar o Open Nacional de Futevôlei é uma prova de que Saquarema é a cidade de todos os esportes. Este evento serve para que adeptos do futevôlei tenham contato com seus ídolos, mas também é uma forma de reforçarmos nosso compromisso com o respeito ao meio ambiente. Será um momento muito especial para saquaremenses e turistas”, afirmou a Prefeita de Saquarema, Lucimar Vidal.',
                'article_id' => 4
            ],
            [
                'text' => 'A Prefeitura de Saquarema também espera movimentar a economia da cidade com o campeonato. A expectativa é que atletas, parentes e torcedores consumam nos hotéis e restaurantes do município, contribuindo para geração de emprego e renda para a região. Não importa quem vença a competição, todos saem ganhando. O Open Nacional de Futevôlei tem entrada gratuita.',
                'article_id' => 4
            ],
            [
                'text' => 'É janeiro, é verão e o sol já está brilhando no céu às 9 horas da manhã. Na areia, um grupo misto de homens e mulheres está jogando futevôlei, cheio de energia antes do trabalho. Se você imaginou a cena acontecendo na praia de Ipanema, errou. Inspirados por essa vibe carioca, cinco amigos paulistanos apaixonados pelo Rio de Janeiro e por futevôlei se reuniram, em 2018, com a ideia de criar um espaço democrático para encontrar os amigos e praticar o esporte. O cenário improvável em São Paulo tomou forma em meados de 2019, no bairro do Butantã, ao lado da Marginal Pinheiros e da Praça Monteiro Lobato. O nome? Calçadão.',
                'article_id' => 5
            ],
            [
                'text' => 'A ideia era unir o estilo de vida praiano ao esporte e foi o futevôlei que deu o norte. O esporte, que é carioca da gema, nasceu nos anos 1960, quando jogar futebol ou qualquer modalidade que não utilizasse rede e um espaço seguramente delimitado foi proibido nas praias do Rio de Janeiro. A imaginação brasileira criou o futevôlei. Desde então o esporte cresceu, e ganhou adeptos por todos os cantos do país.',
                'article_id' => 5
            ],
            [
                'text' => 'No Calçadão, a infraestrutura de vestiário, duchas, restaurante e arborização convida a todos para curtir o dia com a família e os amigos relaxando depois do treino. “O que mais gostamos é que aqui as pessoas acabam se encontrando até sem combinar, como na praia”, diz Caio Troi, um dos sócios do local.',
                'article_id' => 5
            ],
            [
                'text' => 'Na região da Vila Mariana, a Klabin Beach Sports é um desses novos espaços que oferecem aulas de futevôlei e ares de praia aos paulistanos. “Eu e meu sócio, Fábio Seixas, sempre fomos fãs de praia. Eu jogava futevôlei em uma quadra, mas sentia falta de um lugar que unisse o esporte ao lazer. Temos quatro quadras, redário e uma churrasqueira para criar todo o clima praiano”, diz Marcelo Pecora. Lá, um banner na lateral de uma das quadras tem impresso o horizonte de uma praia para alegrar quem chega para jogar.',
                'article_id' => 5
            ],
            [
                'text' => 'O futevôlei foi o responsável por uma virada na vida do alagoano Fábio Alves Soares, o Bello, que se tornou um expoente no esporte: “Eu jogava voleibol, mas tinha que trabalhar para complementar a renda. Quando fui limpar a casa do prefeito, a esposa dele me pediu pra subir em uma árvore. O galho quebrou e eu fraturei os dois braços. Depois, fiquei com medo de jogar vôlei e conheci o futevôlei”. Assim, ele se tornou uma estrela local e ainda adolescente deixou União dos Palmares, no interior de Alagoas, para jogar no Rio de Janeiro e se tornar o Pelé do futevôlei. “É como me chamam por aí”, diz.',
                'article_id' => 5
            ],
            [
                'text' => 'Bello ficou amigo de craques do futebol. Hoje, fora das competições, em São Paulo, treina atletas profissionais e elegeu o Calçadão como seu centro de treinamento e o lugar onde os ilustres amigos boleiros como Neymar, Elano, Amaral e Denilson se encontram para jogar uma partida.',
                'article_id' => 5
            ],
            [
                'text' => 'O restaurante que mantinha filas constantes deixou o Baixo Pinheiros e reabriu as portas nos Jardins (no lugar da pizzaria Piola, na alameda Lorena) e, de quebra, inaugurou uma nova casa, dentro do Calçadão – cada endereço tem o próprio chef: Guilherme Gorgulho e Rodrigo Lodetti, respectivamente. “O cardápio continua basicamente o mesmo, mas como temos dois chefs, deixamos que tivessem autonomia para criar saladas e sanduíches que se tornassem a assinatura de sua própria casa”, explica Kike Penteado, que administra o Botanikafé no Butantã.',
                'article_id' => 5
            ],
            [
                'text' => 'O horário de funcionamento desta unidade é das 7h30 às 21h30, de segunda a sexta. Aos sábados, funciona das 9h às 21h; domingo, das 9h às 17h.',
                'article_id' => 5
            ],
            [
                'text' => 'A novidade do verão é o futmesa, uma vertente que agrega ao futevôlei o tênis de mesa. Oficialmente apresentado ao público em abril de 2019, no Museu do Futebol, em São Paulo, clubes como Corinthians, São Paulo, Palmeiras, Internacional e Atlético-MG já usam a nova modalidade como um forma de treinamento e, também, como recreação nos vestiários antes dos jogos. Além da bola, o futmesa tem, obviamente, uma mesa com rede para a prática. Não é permitido tocar a bola com as mãos, e após no máximo três toques na bola, é necessário colocá-la na metade oposta da mesa, assim como no futevôlei. É possível jogar um contra um ou em duplas e já tem fãs como Neymar, Gabriel Medina e Philippe Coutinho.',
                'article_id' => 5
            ],
            [
                'text' => 'Etapas acontecem em Rio Claro, Barra do Piraí, Volta Redonda e Piraí',
                'article_id' => 6
            ],
            [
                'text' => 'O Sul Fluminense será palco de uma grande celebração do esporte entre os meses de junho e julho com a realização do Circuito Light Sul Fluminense de Futevôlei. A competição regional contará com quatro etapas nas cidades de Rio Claro, Barra do Piraí, Volta Redonda e Piraí, reunindo atletas de toda a região em disputas de alto nível técnico e ações voltadas à inclusão social. O projeto conta com o apoio da Lei Estadual de Incentivo ao Esporte, reforçando o compromisso do Governo do Rio com o fortalecimento do esporte em diferentes regiões do estado.',
                'article_id' => 6
            ],
            [
                'text' => 'Cada etapa reunirá 12 duplas masculinas e 12 duplas femininas, promovendo a valorização do futevôlei regional e incentivando a participação de novos atletas. A competição distribuirá premiação entre as equipes que se destacarem ao longo do circuito.',
                'article_id' => 6
            ],
            [
                'text' => 'Além das competições, o circuito terá forte atuação social por meio da realização de quatro Clínicas Gratuitas de Futevôlei, que acontecerão de segunda a sexta-feira, nos períodos da manhã e da tarde. As atividades serão voltadas para estudantes da rede municipal de ensino e jovens das comunidades locais.',
                'article_id' => 6
            ],
            [
                'text' => 'As clínicas oferecerão aprendizado esportivo, incentivo à prática de hábitos saudáveis, desenvolvimento da disciplina e da convivência social, além de estimular a descoberta de novos talentos para a modalidade.',
                'article_id' => 6
            ],
            [
                'text' => 'A programação também contará com jogos de exibição e atividades de interação com o público, reforçando o papel do esporte como ferramenta de transformação social e integração comunitária.',
                'article_id' => 6
            ],
            [
                'text' => 'Calendário das etapas: Etapa 1, Rio Claro, 08 a 14 de junho; Etapa 2, Barra do Piraí, 22 a 28 de junho; Etapa 3, Volta Redonda, 06 a 12 de julho; e Etapa 4 – Piraí, 20 a 26 de julho.',
                'article_id' => 6
            ],
            [
                'text' => 'O evento promete movimentar a região e consolidar a modalidade como uma importante ferramenta de desenvolvimento e inclusão.',
                'article_id' => 6
            ],
            [
                'text' => 'Niterói - A Taça Brasil de Futevôlei chegou a Niterói nesta sexta (15), e prossegue no sábado (16) e no domingo (17), das 8 às 18h, na Arena PDA, no bairro Ponta D’Areia. E dentro do torneio haverá a aguardada disputa do desafio Sul-Americano de Futevôlei – reunindo os melhores atletas da modalidade no continente. São 26 atletas profissionais, nas categorias masculina e feminina. O evento tem entrada gratuita e é apoiado pela Prefeitura de Niterói, por meio da Secretaria de Esporte e Lazer.',
                'article_id' => 7
            ],
            [
                'text' => 'Os atletas que irão participar contarão com estrutura que terá mesa de frutas, energéticos, área com recovery e uniformes de competição completo (camisa e short), além de prêmios em dinheiro: ao todo, serão distribuídos R$ 16 mil aos vencedores.',
                'article_id' => 7
            ],
            [
                'text' => '"A Taça Brasil é um evento que já acontece aqui em Niterói há alguns anos. Mas esse ano tem um desafio sul-americano, com cerca de 10 países representados. É um evento tradicional de futevôlei da Arena PDA e acontecerá, ainda, um projeto social paralelo ao evento dentro do espaço esportivo. São vários profissionais competindo e, como tem um projeto social de futebol ali dentro, é muito importante para os novos atletas, que estão iniciando a carreira, vejam as referências ao vivo", considera o secretário municipal de Esporte e Lazer, Rubens Goulart.',
                'article_id' => 7
            ],
            [
                'text' => '"O evento já se tornou realidade dentro da modalidade e, assim, com sua estrutura e organização, consegue trazer os melhores atletas do mundo para participação no evento, além de gerar empregos e arrecadar alimentos para serem doados para comunidades carentes da cidade”, disse o organizador do evento, Luiz Claudio Martins.',
                'article_id' => 7
            ],
            [
                'text' => 'O torneio terá transmissão ao vivo e cobertura jornalística antes e depois dos jogos. Equipes da rádio oficial do evento e da FM O Dia vão garantir a animação do evento com distribuição de brindes. Arena PDA estará aberta ao público com estrutura de arquibancada e uma área de alimentação.',
                'article_id' => 7
            ],
            [
                'text' => 'A Copa Salvador OPEN de Futevôlei voltou a movimentar o cenário esportivo baiano nos dias 31 de julho, 1º e 2 de agosto, na Arena Mali, em Salvador. Em mais uma edição marcada por técnica, energia e muita paixão pelo esporte, o torneio reuniu cerca de 200 atletas de diferentes categorias, que protagonizaram três dias de disputas intensas e grandes momentos nas areias.',
                'article_id' => 8
            ],
            [
                'text' => 'Realizada pela RECORD Bahia, em parceria com a FAFEB, a competição reforça a força e a consolidação do projeto no calendário esportivo da Bahia, proporcionando ao público uma experiência que une esporte, entretenimento e emoção. A edição contou com uma premiação especial de quase 20 mil reais, distribuída entre as categorias, além de troféus para os atletas que se destacaram.',
                'article_id' => 8
            ],
            [
                'text' => 'A equipe da RECORD Bahia esteve presente em todos os momentos da competição, com flashes ao vivo durante a programação e uma cobertura especial do evento. A iniciativa reafirma o compromisso da emissora com a promoção do esporte, do bem-estar e da qualidade de vida, fortalecendo a conexão com o público por meio de experiências que vão além da televisão.',
                'article_id' => 8
            ],
            [
                'text' => 'O projeto também se destacou pela força de sua entrega comercial e multiplataforma, com ampla exposição das marcas parceiras na arena, inserções na programação da TV e desdobramentos no ambiente digital. Uma estratégia que amplia a visibilidade dos patrocinadores, potencializa a conexão com o público e gera resultados para as marcas envolvidas.',
                'article_id' => 8
            ],
            [
                'text' => 'A realização da Copa Salvador OPEN de Futevôlei contou com a parceria de grandes marcas. A Le Biscuit, Sotero Ambiental e Gujão Frango Fresquinho participaram como patrocinadores do evento, que também teve o apoio institucional da Prefeitura de Salvador e do Governo do Estado da Bahia, fortalecendo a iniciativa e contribuindo para o sucesso de mais uma edição.',
                'article_id' => 8
            ],
            [
                'text' => 'A RECORD Bahia marcou presença ainda com os apresentadores Adelson Carvalho e Marcus Pimenta, além dos repórteres Gomes Nascimento, Matheus Ramos, Ramon Lisboa, Lícia Fontenele, Paulyane Araújo e Moema Bartira, que acompanharam o evento e levaram ao público os principais momentos da competição.',
                'article_id' => 8
            ],
            [
                'text' => 'Com mais uma edição de sucesso, a Copa Salvador OPEN de Futevôlei reafirma sua relevância no cenário esportivo baiano e fortalece a atuação da RECORD Bahia na criação de projetos que conectam marcas e público por meio do esporte, do lazer, da saúde e do entretenimento.',
                'article_id' => 8
            ]
        ];

        foreach ($paragraphs as $p) {
            Paragraph::create($p);
        }
    }
}
