@props(['active' => false])

<a
    class="mb-auto w-auto h-auto text-base font-medium
        {{ $active ? 
            "hidden" : 
            "border border-black border-solid p-2 w-full bg-[#3F95C5] shadow-lg 
            hover:bg-blue-950 hover:text-white"
        }}"
    {{ $attributes }}
>
    {{ $slot }}
</a>