@php
    $menus = [
        ['label' => 'Beranda', 'icon' => 'house.svg', 'href' => route('customer.dashboard'), 'active' => request()->routeIs('customer.dashboard')],
        ['label' => 'Produk', 'icon' => 'package.svg', 'href' => route('customer.products.index'), 'active' => request()->routeIs('customer.products.*')],
        ['label' => 'Keranjang', 'icon' => 'shopping-cart.svg', 'href' => route('customer.cart.index'), 'active' => request()->routeIs('customer.cart.*')],
        ['label' => 'Aktivitas', 'icon' => 'package-check.svg', 'href' => route('customer.orders.index'), 'active' => request()->routeIs('customer.orders.*')],
        ['label' => 'Chat', 'icon' => 'chat.svg', 'href' => route('chat.index'), 'active' => request()->routeIs('chat.*')],
        ['label' => 'Favorit', 'icon' => 'bookmark.svg', 'href' => route('customer.favorites.index'), 'active' => request()->routeIs('customer.favorites.*')],
        ['label' => 'Agrivo AI', 'icon' => 'bot.svg', 'href' => route('customer.agrivo-ai'), 'active' => request()->routeIs('customer.agrivo-ai')],
        ['label' => 'Customer Service', 'icon' => 'message-circle-more.svg', 'href' => route('support.index'), 'active' => request()->routeIs('support.*')],
        ['label' => 'Pengaturan', 'icon' => 'settings.svg', 'href' => route('profile.edit'), 'active' => request()->routeIs('profile.edit')],
    ];
@endphp

<aside class="lg:sticky lg:top-5 lg:h-[calc(100vh-2.5rem)] lg:w-72 lg:shrink-0">
    <div class="flex h-full flex-col overflow-hidden rounded-2xl border border-emerald-700 bg-gradient-to-b from-emerald-700 via-green-700 to-emerald-800 text-white shadow-xl shadow-emerald-900/20">
        <div class="border-b border-white/10 p-5">
            <div class="flex items-center gap-3">
                <div class="grid h-11 w-11 place-items-center rounded-2xl bg-white/15 p-2 text-white shadow-lg">
                    <img src="{{ asset('icons/agriconnectlogo.png') }}" alt="AgriConnect" class="h-full w-full object-contain">
                </div>
                <div>
                    <p class="text-lg font-bold text-white">AgriConnect</p>
                    <p class="text-sm text-emerald-50">Marketplace pembeli</p>
                </div>
            </div>
        </div>

        <nav class="flex gap-2 overflow-x-auto p-3 lg:flex-1 lg:flex-col lg:overflow-x-visible lg:p-4">
            @foreach ($menus as $menu)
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
            @endforeach
        </nav>
    </div>
</aside>
