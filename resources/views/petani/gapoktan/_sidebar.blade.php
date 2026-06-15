@php
    $menus = [
        ['label' => 'Beranda', 'icon' => 'house.svg', 'href' => route('petani.dashboard'), 'active' => request()->routeIs('petani.dashboard')],
        ['label' => 'Produk', 'icon' => 'package.svg', 'href' => route('petani.products.index'), 'active' => request()->routeIs('petani.products.index', 'petani.products.show', 'petani.products.edit')],
        ['label' => 'Tambah Produk', 'icon' => 'package.svg', 'href' => route('petani.products.create'), 'active' => request()->routeIs('petani.products.create')],
        ['label' => 'Pesanan', 'icon' => 'shopping-cart.svg', 'href' => '#pesanan', 'active' => false],
        ['label' => 'Gapoktan', 'icon' => 'users.svg', 'href' => route('petani.gapoktan.index'), 'active' => request()->routeIs('petani.gapoktan.*')],
        ['label' => 'Produk Gapoktan', 'icon' => 'package-plus.svg', 'href' => route('petani.gapoktan-products.index'), 'active' => request()->routeIs('petani.gapoktan-products.*')],
        ['label' => 'Agrivo', 'icon' => '🤖', 'href' => 'javascript:void(0);', 'active' => false],
        ['label' => 'Notifikasi', 'icon' => 'bell.svg', 'href' => '#notifikasi', 'active' => false],
        ['label' => 'Pengaturan', 'icon' => 'settings.svg', 'href' => route('profile.edit'), 'active' => request()->routeIs('profile.edit')],
    ];
@endphp

<aside class="lg:sticky lg:top-5 lg:h-[calc(100vh-2.5rem)] lg:w-72 lg:shrink-0">
    <div class="flex h-full flex-col overflow-hidden rounded-2xl border border-emerald-700 bg-gradient-to-b from-emerald-700 via-green-700 to-emerald-800 text-white shadow-xl shadow-emerald-900/20">
        <div class="border-b border-white/10 p-5 text-white">
            <div class="flex items-center gap-3">
                <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white/15 p-2 shadow-lg">
                    <img src="{{ asset('icons/agriconnectlogo.png') }}" alt="AgriConnect" class="h-full w-full object-contain">
                </div>
                <div>
                    <p class="text-lg font-bold">AgriConnect</p>
                    <p class="text-sm text-emerald-50">Panel Petani</p>
                </div>
            </div>
        </div>

        <nav class="flex gap-2 overflow-x-auto p-3 lg:flex-1 lg:flex-col lg:overflow-x-visible lg:p-4">
            @foreach ($menus as $menu)
                @if ($menu['label'] === 'Agrivo')
                    <button
                        type="button"
                        onclick="event.preventDefault()"
                        class="group flex min-w-max items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition duration-200 text-emerald-50 hover:bg-white/12 hover:text-white cursor-pointer"
                    >
                        <span class="grid h-5 w-5 place-items-center text-lg leading-none transition duration-200 group-hover:scale-110">
                            {{ $menu['icon'] }}
                        </span>
                        <span>{{ $menu['label'] }}</span>
                    </button>
                @else
                    <a href="{{ $menu['href'] }}" class="group flex min-w-max items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition duration-200 {{ $menu['active'] ? 'bg-white text-emerald-800 shadow-lg shadow-emerald-950/15' : 'text-emerald-50 hover:bg-white/12 hover:text-white' }}">
                        <span class="grid h-5 w-5 place-items-center text-lg leading-none transition duration-200 group-hover:scale-110 [&>svg]:h-5 [&>svg]:w-5">
                            @if (str_ends_with($menu['icon'], '.svg') && file_exists(resource_path('icons/' . $menu['icon'])))
                                {!! file_get_contents(resource_path('icons/' . $menu['icon'])) !!}
                            @else
                                {{ $menu['icon'] }}
                            @endif
                        </span>
                        <span>{{ $menu['label'] }}</span>
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="hidden border-t border-white/10 p-4 lg:block">
            <div class="rounded-2xl bg-white/12 p-4">
                <p class="text-xs font-semibold uppercase text-emerald-100">Akun Petani</p>
                <p class="mt-2 truncate font-bold text-white">{{ auth()->user()->name }}</p>
                <p class="truncate text-sm text-emerald-100">{{ auth()->user()->email }}</p>
            </div>
        </div>
    </div>
</aside>
