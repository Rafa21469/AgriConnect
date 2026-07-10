@php
    $gapoktanActive = request()->routeIs('petani.gapoktan.*', 'petani.gapoktan-products.*', 'petani.gapoktan-orders.*');

    $menus = [
        ['label' => 'Beranda', 'icon' => 'house.svg', 'href' => route('petani.dashboard'), 'active' => request()->routeIs('petani.dashboard')],
        ['label' => 'Produk', 'icon' => 'package.svg', 'href' => route('petani.products.index'), 'active' => request()->routeIs('petani.products.index', 'petani.products.show', 'petani.products.edit')],
        ['label' => 'Tambah Produk', 'icon' => 'package-plus.svg', 'href' => route('petani.products.create'), 'active' => request()->routeIs('petani.products.create')],
        ['label' => 'Rencana Panen', 'icon' => 'wheat.svg', 'href' => route('petani.harvest-plans.index'), 'active' => request()->routeIs('petani.harvest-plans.*')],
        ['label' => 'Pesanan', 'icon' => 'shopping-cart.svg', 'href' => route('petani.orders.index'), 'active' => request()->routeIs('petani.orders.*')],
        ['label' => 'Ulasan Toko', 'icon' => 'star.svg', 'href' => route('petani.reviews.index'), 'active' => request()->routeIs('petani.reviews.*')],
        [
            'label' => 'Gapoktan',
            'icon' => 'users.svg',
            'active' => $gapoktanActive,
            'children' => [
                ['label' => 'Grup Gapoktan', 'href' => route('petani.gapoktan.index'), 'active' => request()->routeIs('petani.gapoktan.*')],
                ['label' => 'Produk Gapoktan', 'href' => route('petani.gapoktan-products.index'), 'active' => request()->routeIs('petani.gapoktan-products.*')],
                ['label' => 'Pesanan Gapoktan', 'href' => route('petani.gapoktan-orders.index'), 'active' => request()->routeIs('petani.gapoktan-orders.*')],
            ],
        ],
        ['label' => 'Chat', 'icon' => 'chat.svg', 'href' => route('chat.index'), 'active' => request()->routeIs('chat.*')],
        ['label' => 'Agrivo AI', 'icon' => 'bot.svg', 'href' => route('petani.agrivo-ai'), 'active' => request()->routeIs('petani.agrivo-ai')],
        ['label' => 'Customer Service', 'icon' => 'message-circle-more.svg', 'href' => route('support.index'), 'active' => request()->routeIs('support.*')],
        ['label' => 'Pengaturan', 'icon' => 'settings.svg', 'href' => route('profile.edit'), 'active' => request()->routeIs('profile.edit')],
    ];
@endphp

<div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <button
        type="button"
        @click="sidebarOpen = true"
        aria-label="Buka menu"
        class="fixed left-4 top-4 z-40 grid h-11 w-11 place-items-center rounded-xl bg-white text-slate-600 shadow-lg shadow-slate-900/10 ring-1 ring-slate-200 transition hover:bg-slate-50 lg:hidden dark:bg-zinc-900 dark:text-zinc-300 dark:shadow-black/30 dark:ring-zinc-700 dark:hover:bg-zinc-800"
    >
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
        </svg>
    </button>

    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden dark:bg-black/60"
        style="display: none;"
    ></div>

    <aside
        class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full transform transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:w-72 lg:shrink-0 lg:translate-x-0"
        :class="sidebarOpen && 'translate-x-0'"
    >
        <div class="flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white text-slate-600 shadow-xl shadow-slate-900/10 lg:rounded-none lg:border-0 lg:border-r lg:shadow-none dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400 dark:shadow-black/30">
            <div class="flex items-center justify-between border-b border-slate-100 p-5 dark:border-zinc-800">
                <a href="{{ route('petani.dashboard') }}" class="flex items-center gap-3 transition hover:opacity-80">
                    <img src="{{ asset('icons/agriconnectlogo.png') }}" alt="AgriConnect" class="h-14 w-14 object-contain">
                    <div>
                        <p class="text-lg font-bold text-slate-900 dark:text-zinc-100">AgriConnect</p>
                        <p class="text-sm text-slate-500 dark:text-zinc-400">Panel Petani</p>
                    </div>
                </a>
                <button
                    type="button"
                    @click="sidebarOpen = false"
                    aria-label="Tutup menu"
                    class="grid h-9 w-9 shrink-0 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-50 hover:text-slate-600 lg:hidden dark:text-zinc-500 dark:hover:bg-zinc-800 dark:hover:text-zinc-300"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex flex-1 flex-col gap-2 overflow-y-auto overflow-x-hidden p-3 lg:p-4">
                @foreach ($menus as $menu)
                    @if (! empty($menu['children']))
                        <div x-data="{ open: {{ $menu['active'] ? 'true' : 'false' }} }">
                            <button
                                type="button"
                                @click="open = !open"
                                class="group flex w-full min-w-max items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition duration-200 {{ $menu['active'] ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-100' }}"
                            >
                                <span class="grid h-5 w-5 place-items-center text-lg leading-none transition duration-200 group-hover:scale-110 [&>svg]:h-5 [&>svg]:w-5 {{ $menu['active'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400 group-hover:text-slate-600 dark:text-zinc-500 dark:group-hover:text-zinc-300' }}">
                                    @if (str_ends_with($menu['icon'], '.svg') && file_exists(resource_path('icons/' . $menu['icon'])))
                                        {!! file_get_contents(resource_path('icons/' . $menu['icon'])) !!}
                                    @else
                                        {{ $menu['icon'] }}
                                    @endif
                                </span>
                                <span class="flex-1 text-left">{{ $menu['label'] }}</span>
                                <svg class="h-4 w-4 shrink-0 transition duration-200 {{ $menu['active'] ? 'rotate-180' : '' }}" :class="open && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>

                            <div class="submenu-collapse {{ $menu['active'] ? 'is-open' : '' }}" :class="open && 'is-open'">
                                <div class="ml-5 mt-1 flex flex-col gap-1 border-l border-slate-100 pl-4 dark:border-zinc-800">
                                    @foreach ($menu['children'] as $child)
                                        <a href="{{ $child['href'] }}" @click="sidebarOpen = false" class="rounded-lg px-3 py-2 text-sm font-semibold transition duration-200 hover:translate-x-1 {{ $child['active'] ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-100' }}">
                                            {{ $child['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ $menu['href'] }}" @click="sidebarOpen = false" class="group flex min-w-max items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition duration-200 {{ $menu['active'] ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-100' }}">
                            <span class="grid h-5 w-5 place-items-center text-lg leading-none transition duration-200 group-hover:scale-110 [&>svg]:h-5 [&>svg]:w-5 {{ $menu['active'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400 group-hover:text-slate-600 dark:text-zinc-500 dark:group-hover:text-zinc-300' }}">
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
        </div>
    </aside>
</div>
