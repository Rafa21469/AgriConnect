@props(['iconClass' => 'h-1/3 w-1/3'])

{{-- Placeholder gambar produk: ilustrasi daun di atas pola gradasi lembut,
     menggantikan emoji agar terlihat lebih matang & konsisten di seluruh app. --}}
<div {{ $attributes->class('relative grid h-full w-full place-items-center overflow-hidden bg-gradient-to-br from-emerald-50 to-emerald-100/60') }}>
    <div class="pointer-events-none absolute inset-0 opacity-[0.07]"
         style="background-image: radial-gradient(currentColor 1px, transparent 1px); background-size: 14px 14px; color: #047857;"></div>
    <span class="{{ $iconClass }} text-emerald-600/70 [&>svg]:h-full [&>svg]:w-full">
        {!! file_get_contents(resource_path('icons/leafy-green.svg')) !!}
    </span>
</div>
