@props([
    'pages' => []
])

<nav class="relative bg-[#3F95C5]">
    <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
        <div class="relative flex h-16 items-center justify-between">
            <div class="flex flex-1 w-auto h-auto items-center justify-center md:justify-start">
                <div class="flex shrink-0 items-center">
                    <img src="/images/logo.png" alt="Futvôlei-p10" class="h-10 w-auto" />
                </div>
                <div class="hidden md:ml-6 md:block">
                    <div class="mt-2 flex items-center space-x-4">
                        @foreach ($pages as $p)
                            <x-nav-link href="{{ $p['url'] }}" :active="request()->is(ltrim($p['url'], '/'))">
                                {{ $p['name'] }}
                            </x-nav-link>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="hidden md:inline-block relative group">
                <button class="px-4 text-base font-medium text-gray-300 hover:bg-white/5 
                    hover:text-white"
                >
                    Menu
                </button>
                <div class="absolute right-0 hidden group-hover:flex flex-col w-48 bg-white 
                    border border-gray-200 shadow-lg rounded-md mt-1 z-40"
                >
                    @foreach ($pages as $p)
                        <x-nav-link-menu href="{{ $p['url'] }}" :active="request()->is($p['url'])">
                            {{ $p['name'] }}
                        </x-nav-link-menu>
                    @endforeach
                </div>
            </div>
            <div class="md:hidden inline-block">
                <button
                    onclick="document.getElementById('mobile-menu').classList.remove('hidden')" 
                    class="bg-transparent text-white p-3 rounded-md"
                >
                    Menu
                </button>
                <div
                    id="mobile-menu"
                    class="hidden fixed inset-0 flex flex-col justify-center items-center w-screen 
                        h-screen space-y-12 bg-[#A6CADA] z-50"
                >
                    <button
                        onclick="document.getElementById('mobile-menu').classList.add('hidden')"
                        class="border border-black border-solid p-2 w-4/5 text-base shadow-lg 
                            hover:bg-blue-950 hover:text-white uppercase"
                    >
                        <span class="font-bold text-xl">X</span> Fechar menu
                    </button>
                    <nav class="flex flex-col w-4/5 space-y-4 text-center text-base uppercase">
                        @foreach ($pages as $p)
                            <x-nav-link-mobile href="{{ $p['url'] }}" :active="request()->is($p['url'])">
                                {{ $p['name'] }}
                            </x-nav-link-mobile>
                        @endforeach
                    </nav>
                </div>
            </div>
        </div>
    </div>
</nav>