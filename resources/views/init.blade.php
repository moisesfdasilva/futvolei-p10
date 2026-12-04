<x-layout>
    <div class="min-h-dvh flex flex-col bg-center bg-cover bg-[url(/images/bgweb2.png)]">
        <x-nav :pages="$pages"></x-nav>

        <main class="flex-grow flex flex-col p-2 content-start w-full md:w-4/5 min-[905px]:w-[724px] mx-auto bg-[#FFFFFF]">
            <div class="flex justify-center items-center">
                <img
                    src="/images/logo.png"
                    alt="fut-p10"
                    class="mt-14 pt-2 pb-12 h-auto w-1/2"
                />
            </div>
            <form method="POST" action="/" class="mb-12 px-12 w-full">
                <label class="pt-1 pb-2 text-lg">
                    ACESSE A SUA CONTA
                </label>
                <input type="email" id="email" name="email">
                <div class="flex items-center border-b border-black py-2 mt-8">
                    <input
                        class="appearance-none bg-transparent border-none w-full text-gray-700 leading-tight focus:outline-none"
                        type="email"
                        placeholder="E-MAIL"
                        aria-label="email"
                        name="email"
                    >
                </div>
                <div class="flex items-center border-b border-black py-2 mt-8">
                    <input
                        class="appearance-none bg-transparent border-none w-full text-gray-700 leading-tight focus:outline-none"
                        type="password"
                        placeholder="SENHA"
                        aria-label="password"
                        name="password"
                    >
                </div>
                <button
                    type="submit"
                    class="p-2 mt-12 text-center border border-black border-solid w-full bg-[#FFFFFF] hover:bg-blue-950"
                >
                    INICIAR SESSÃO
                </button>
                
                <p class="mt-2">Esqueceu sua senha de acesso?</p>
                <p class="mt-14">PRECISA DE UMA CONTA?</p>

                <a
                    href="/register"
                    class="p-2 mt-6 text-center border border-black border-solid block w-full bg-[#FFFFFF] hover:bg-blue-950"
                >
                    REGISTRE-SE
                </a>
            </form>
        </main>

        <x-footer></x-footer>
    
    </div>
</x-layout>
