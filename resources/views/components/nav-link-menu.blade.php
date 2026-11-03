@props(['active' => false])

<a
    class="mb-auto mb-4 w-auto h-auto text-base font-medium
        {{ $active ? 
            "hidden" : 
            "p-2 hover:bg-blue-950 hover:text-white"
        }}"
    {{ $attributes }}
>
    {{ $slot }}
</a>