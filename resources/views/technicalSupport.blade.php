<x-layout>
    <div class="min-h-dvh flex flex-col bg-center bg-cover bg-[url(/images/bgweb2.png)]">
        <x-nav :pages="$pages"></x-nav>

        <main class="flex-grow flex flex-col p-2 content-start w-full md:w-4/5 min-[1500px]:w-[1200px] mx-auto bg-[#FFFFFF]">
            <h1 class="ml-6 pt-2 pb-2 text-2xl">
                Suporte Técnico
            </h1>
            <h2 class="ml-6 pt-2 pb-6 text-xl">
                Resolva seus problemas entrando em contato conosco, pelo nosso suporte técnico virtual web  ou através do Whatsapp.
            </h2>
            <div class="flex justify-center items-center">
                <img
                    src="/images/smartphone.png"
                    alt="fut-p10"
                    class="pt-2 pb-8 h-auto w-4/5 md:w-[615px]"
                />
            </div>
            <div class="mb-6 ml-6">
                <p class="pb-4">
                    Como tenho acesso ao suporte técnico?
                </p>
                <p class="pb-4">
                    É super fácil e rápido ter o nosso suporte. 
                    Você pode acessar o Técnico Virtual direto no seu navegador. 
                    Basta fazer login.
                </p>
                <p>
                    Ou se preferir pode acessar o Técnico Virtual via Whatsapp.
                </p>
            </div>
            <div class="flex flex-row mb-6 ml-6">
                <img src="/images/chat.png" alt="chat" class="h-12 w-12"/>
                <p class="p-2">Técnico Virtual Web</p>
            </div>
            <div class="flex flex-row mb-12 ml-6">
                <img src="/images/whatsapp.png" alt="whatsapp" class="h-12 w-12"/>
                <p class="p-2">Whatsapp</p>
            </div>
        </main>

        <x-footer></x-footer>
        
    </div>
</x-layout>
