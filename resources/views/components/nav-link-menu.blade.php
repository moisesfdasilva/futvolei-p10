@props(['active' => false])

<a
    class="mb-auto pb-4 w-auto h-auto text-base font-medium
        {{ $active ? 
            "hidden" : 
            "p-2 hover:bg-blue-950"
        }}"
    {{ $attributes }}
>
    {{ $slot }}
</a>