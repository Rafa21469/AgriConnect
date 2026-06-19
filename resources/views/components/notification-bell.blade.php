@php
    $activity = auth()->user()->recentActivity(6);
    $unreadCount = auth()->user()->unreadActivityCount();
@endphp

<details class="relative">
    <summary class="list-none [&::-webkit-details-marker]:hidden">
        <span {{ $attributes->merge(['class' => 'relative grid h-12 w-12 cursor-pointer place-items-center rounded-2xl transition focus:outline-none focus:ring-2']) }}>
            <span class="[&>svg]:h-5 [&>svg]:w-5">
                {!! file_get_contents(resource_path('icons/bell.svg')) !!}
            </span>
            @if ($unreadCount > 0)
                <span class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-red-500 px-1 text-xs font-bold text-white">
                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                </span>
            @endif
        </span>
    </summary>

    <div class="absolute right-0 z-50 mt-2 w-80 overflow-hidden rounded-xl bg-white text-slate-700 shadow-xl shadow-emerald-950/20 ring-1 ring-black/5">
        <div class="border-b border-emerald-100 px-4 py-3">
            <p class="text-sm font-bold text-slate-950">Notifikasi</p>
        </div>

        @if ($activity->isEmpty())
            <div class="px-4 py-6 text-center text-sm text-slate-500">
                Tidak ada notifikasi baru.
            </div>
        @else
            <ul class="max-h-80 divide-y divide-emerald-100 overflow-y-auto">
                @foreach ($activity as $item)
                    <li>
                        <a href="{{ $item['url'] ?? '#' }}" class="flex items-start gap-3 px-4 py-3 transition hover:bg-emerald-50/60">
                            <div class="grid h-9 w-9 shrink-0 place-items-center rounded-xl {{ $item['type'] === 'chat' ? 'bg-emerald-600 text-xs font-bold text-white' : 'bg-emerald-50 text-base' }}">
                                {{ $item['icon'] }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold text-slate-950">{{ $item['title'] }}</p>
                                <p class="mt-0.5 truncate text-xs text-slate-500">{{ $item['body'] }}</p>
                            </div>
                            <span class="shrink-0 text-xs text-slate-400">{{ $item['time']->diffForHumans(null, true) }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif

        <a href="{{ route('notifications.index') }}" class="block border-t border-emerald-100 px-4 py-3 text-center text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">
            Lihat semua notifikasi
        </a>
    </div>
</details>
