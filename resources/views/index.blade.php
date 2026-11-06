<x-layout>
    <div class="min-h-dvh flex flex-col bg-center bg-cover bg-[url(/images/bgweb2.png)]">
        <x-nav :pages="$pages"></x-nav>
    
        <main class="flex-grow flex flex-col p-2 content-start min-[1680px]:flex-row min-[1680px]:flex-wrap 
            min-[1680px]:justify-around items-center w-full md:w-4/5 mx-auto bg-[#FFFFFF]"
        >
            @foreach ($articles as $a)
                <a
                    href="/details/{{ $a['id'] }}"
                    class="flex flex-row p-2 my-2 max-w-sm md:max-w-2xl h-36 md:h-auto overflow-hidden bg-white border border-black"
                >
                    <div class="w-1/3 md:w-1/3 h-full md:h-auto relative flex-shrink-0">
                        <img class="absolute inset-0 w-full h-full object-cover" 
                            src={{ "/images/articles/" . $a['url_img'] . ".png" }} alt="Imagem do evento"
                        >
                    </div>
                    <div class="flex flex-col justify-between px-3 md:p-6 w-2/3 md:w-2/3 leading-tight md:leading-normal">
                        <div>
                            <h2 class="text-sm md:text-xl font-bold text-gray-900 line-clamp-3 md:line-clamp-none">
                                {{ $a['title'] }}
                            </h2>
                            <h2 class="hidden pt-2 pb-2 md:text-x font-bold text-gray-600 line-clamp-1 md:line-clamp-none">
                                {{ $a['subtitle'] }}
                            </h2>
                            <p class="text-gray-600 text-xs md:text-sm mt-1 md:mt-0 mb-0 md:mb-4 line-clamp-4 md:line-clamp-5">
                                {{ $a['paragraphs'][0]['text'] }}
                            </p>
                        </div>
                    </div>
                </a>
            @endforeach
            <div>
                {{ $articles->links() }}
            </div>
        </main>

        <x-footer></x-footer>

    </div>

</x-layout>
