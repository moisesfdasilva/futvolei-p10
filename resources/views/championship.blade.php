<x-layout>
    <div class="min-h-dvh flex flex-col bg-center bg-cover bg-[url(/images/bgweb2.png)]">
        <x-nav :pages="$pages"></x-nav>
        
        <main class="flex-grow flex flex-col p-2 content-start w-full md:w-4/5 min-[905px]:w-[724px] mx-auto bg-[#FFFFFF]">
            <div class="flex justify-center">
                <h1 class="ml-6 pt-6 pb-6 text-xl md:ml-12 md:pt-4 md:pb-2 md:text-2xl">
                    Torneios
                </h1>
            </div>
            <div class="px-12 mb-6 flex flex-col">
                <div class="flex justify-between items-center">
                    <img
                        src="/images/champ-1.png"
                        alt="champ-1"
                        class="pb-2 pr-1 h-auto w-1/2 rounded-full object-cover"
                    />
                    <img
                        src="/images/champ-2.png"
                        alt="champ-2"
                        class="pb-2 pl-1 h-auto w-1/2 rounded-full object-cover"
                    />
                </div>
                <div class="flex justify-between items-center">
                    <img
                        src="/images/champ-3.png"
                        alt="champ-3"
                        class="pb-2 pr-1 h-auto w-1/2 rounded-full object-cover"
                    />
                    <img
                        src="/images/champ-4.png"
                        alt="champ-4"
                        class="pb-2 pl-1 h-auto w-1/2 rounded-full object-cover"
                    />
                </div>
            </div>
            <form method="POST" action="/" class="mt-12 mb-12 px-12 w-full">
                <label class="pt-1 pb-2 text-lg">
                    Nome
                </label>
                <div class="py-2 mt-4 mb-4 flex items-center border border-black">
                    <input
                        class="appearance-none bg-transparent border-none w-full text-gray-700 leading-tight focus:outline-none"
                        type="text"
                        aria-label="name"
                        name="name"
                    >
                </div>
                <label class="pt-1 pb-2 text-lg">
                    Dupla
                </label>
                <div class="py-2 mt-4 mb-4 flex items-center border border-black">
                    <input
                        class="appearance-none bg-transparent border-none w-full text-gray-700 leading-tight focus:outline-none"
                        type="text"
                        aria-label="pair"
                        name="pair"
                    >
                </div>
                <label class="pt-1 pb-2 text-lg">
                    Tipo
                </label>
                <div class="py-2 mt-4 mb-4 flex items-center border border-black">
                    <input
                        class="appearance-none bg-transparent border-none w-full text-gray-700 leading-tight focus:outline-none"
                        type="text"
                        aria-label="type"
                        name="type"
                    >
                </div>
                <button
                    type="submit"
                    class="p-2 mt-12 text-center border border-black border-solid w-full bg-[#FFFFFF] hover:bg-blue-950"
                >
                    Confirmar
                </button>
            </form>
            <div class="mb-12 w-full">
                <h2 class="p-2 text-lg">Regras do futevôlei:</h2>
                <h3 class="p-2">Quadra</h3>
                <p class="p-2">
                    A quadra de futevôlei é de areia e mede 18x9 metros. Há linhas laterais e de fundo, mas não há linhas de centro.
                </p>
                <p class="p-2">
                    A zona de saque fica atrás da linha de fundo.
                </p>
                <h3 class="p-2">Rede</h3>
                <p class="p-2">
                    A rede de futevôlei mede 9,5 metros de comprimento por 1 metro de largura. Ela é colocada com as seguintes alturas: 2,20 metros (nos jogos masculinos) e 2,10 metros (nos jogos femininos).
                </p>
                <h3 class="p-2">
                    Bola
                </h3>
                <p class="p-2">
                    Em um jogo, todas as bolas usadas devem ter as mesmas características quanto ao tamanho, a pressão e o tipo.
                </p>
                <p class="p-2">
                    A bola de futevôlei mede entre 68 e 70 centímetros e a sua pressão deve ter 0,56/0,63 Kg/cm.
                </p>
                <h3 class="p-2">
                    Jogadores
                </h3>
                <p class="p-2">
                    A equipe de futevôlei pode ser formada por 2 jogadores, jogando-se em duplas (no caso dos campeonatos oficiais), ou por 4 jogadores em cada equipe, sendo um deles o capitão.
                </p>
                <h3 class="p-2">
                    Uniforme e acessórios
                </h3>
                <p class="p-2">
                    O uniforme do futevôlei é short, ou calção, e camisa de malha, ou camiseta.
                </p>
            </div>
        </main>

        <x-footer></x-footer>

    </div>
</x-layout>
