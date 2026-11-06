<x-layout>
    <div class="min-h-dvh flex flex-col bg-center bg-cover bg-[url(/images/bgweb2.png)]">
        <x-nav :pages="$pages"></x-nav>

        <!-- 'title','subtitle','url_img','user_cpf','source' -->
    
        <main class="flex-grow flex flex-col p-2 content-start w-full md:w-4/5 min-[1500px]:w-[1200px] mx-auto bg-[#FFFFFF]">
            <h1 class="ml-6 pt-2 pb-1 text-2xl md:ml-12 md:pt-4 md:pb-2 md:text-4xl">
                {{ $article['title'] }}
            </h1>
            <h2 class="ml-6 pt-1 pb-2 text-xl md:ml-12 md:pt-2 md:pb-4 md:text-2xl">
                {{ $article['subtitle'] }}
            </h2>
            <div class="flex justify-center items-center">
                <img
                    src={{ "/images/articles/" . $article['url_img'] . ".png" }}
                    alt="fut-p10"
                    class="pt-2 pb-12 h-auto w-9/10 md:w-[615px]"
                />
            </div>

            @foreach ($article['paragraphs'] as $p)
                <p class="ml-4 mr-4 pt-1 pb-2 text-sm md:ml-10 md:mr-10 md:pt-2 md:pb-4 md:text-base text-justify">
                    {{ $p['text'] }}
                </p>
            @endforeach
            <div class="p-8"></div>
        </main>

        <x-footer></x-footer>

    </div>

</x-layout>
