@props(['active' => false])

<a
    class="mb-2 text-base font-medium
        {{ $active ? 
            "hidden" : 
            "text-gray-300 hover:bg-white/5 hover:text-white"
        }}"
    {{ $attributes }}
>
    {{ $slot }}
</a>