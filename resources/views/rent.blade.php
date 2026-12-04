<x-layout>
    <div class="min-h-dvh flex flex-col bg-center bg-cover bg-[url(/images/bgweb2.png)]">
        <x-nav :pages="$pages"></x-nav>
        <main class="flex-grow flex flex-col p-2 content-start w-full md:w-4/5 min-[905px]:w-[724px] mx-auto bg-[#FFFFFF]">
            <div class="flex justify-center">
                <h1 class="ml-6 pt-6 pb-6 text-xl md:ml-12 md:pt-4 md:pb-2 md:text-2xl">
                    Aluguel
                </h1>
            </div>
            <div class="px-12 mb-6 flex flex-col">
                <div class="flex justify-between items-center">
                    <img
                        src="/images/champ-1.png"
                        alt="champ-1"
                        class="pb-2 pr-1 h-auto w-1/2 rounded-full object-cover"
                    />
                    <div>
                        <p>Rede de vôlei Gismar</p>
                        <p>compra: R$ 499</p>
                        <p>aluguel: R$ 50</p>
                    </div>
                </div>
            </div>
            <form method="POST" action="/" class="mt-12 mb-12 px-12 w-full">
                <label class="pt-1 pb-2 text-lg">
                    Forma de Pagamento
                </label>
                <div class="py-2 mt-4 mb-4 flex items-center border border-black">
                    <input
                        class="appearance-none bg-transparent border-none w-full text-gray-700 leading-tight focus:outline-none"
                        type="text"
                        aria-label="payment"
                        name="payment"
                    >
                </div>
                <button
                    type="submit"
                    class="p-2 mt-12 text-center border border-black border-solid w-full bg-[#FFFFFF] hover:bg-blue-950"
                >
                    Confirmar
                </button>
            </form>
        </main>

        <x-footer></x-footer>

    </div>
</x-layout>
