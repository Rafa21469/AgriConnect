@props(['src', 'alt' => ''])

{{-- Thumbnail yang bisa diklik untuk membuka pratinjau gambar penuh (foto saja + tombol x),
     dipakai di mana pun ada foto produk/rencana panen yang perlu di-zoom. --}}
<div x-data="{ open: false }" class="contents">
    <button type="button" x-on:click="open = true" class="block shrink-0 cursor-zoom-in focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
        <img src="{{ $src }}" alt="{{ $alt }}" {{ $attributes->class('object-cover') }}>
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition.opacity
        x-on:keydown.escape.window="open = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/75 p-4"
        role="dialog"
        aria-modal="true"
        aria-label="Pratinjau gambar {{ $alt }}"
    >
        <button type="button" x-on:click="open = false" class="absolute inset-0 h-full w-full cursor-default" aria-label="Tutup pratinjau gambar"></button>

        <div class="relative z-10 max-h-full max-w-full">
            <img src="{{ $src }}" alt="{{ $alt }}" class="h-[800px] w-[800px] max-h-[92vh] max-w-[92vw] rounded-xl object-contain">
            <button type="button" x-on:click="open = false" class="absolute -right-3 -top-3 grid h-10 w-10 place-items-center rounded-full bg-white text-slate-700 shadow-lg transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500" aria-label="Tutup">
                <span class="h-5 w-5 [&>svg]:h-5 [&>svg]:w-5">{!! file_get_contents(resource_path('icons/x.svg')) !!}</span>
            </button>
        </div>
    </div>
</div>
